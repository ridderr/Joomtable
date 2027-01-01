#!/usr/bin/env python3
"""Build Joomtable's Joomla installable package from the repository sources."""
from pathlib import Path
from io import BytesIO
from zipfile import ZipFile, ZIP_DEFLATED
import xml.etree.ElementTree as ET
import re
import hashlib

ROOT = Path(__file__).resolve().parent
MANIFEST = ROOT / 'pkg_joomtable.xml'
PARTS = {'com_joomtable.zip': 'com_joomtable',
         'plg_content_joomtable.zip': 'plg_content_joomtable'}


def manifest_version(path):
    if not path.is_file():
        raise ValueError(f'Missing manifest: {path}')
    version = ET.parse(path).getroot().findtext('version')
    if not version or not re.fullmatch(r'[0-9]+(?:\.[0-9]+){2}(?:[-.][a-zA-Z0-9]+)*', version):
        raise ValueError(f'Invalid version in {path}: {version!r}')
    return version


def archive_folder(folder):
    buffer = BytesIO()
    with ZipFile(buffer, 'w', ZIP_DEFLATED) as archive:
        for path in sorted(folder.rglob('*')):
            if path.is_file():
                archive.write(path, path.relative_to(folder).as_posix())
    return buffer.getvalue()


def main():
    version = manifest_version(MANIFEST)
    package_root = ET.parse(MANIFEST).getroot()
    updates = ET.parse(ROOT / 'docs' / 'updates.xml').getroot().find('update')
    if updates is None or updates.findtext('version') != version or updates.findtext('element') != 'pkg_joomtable' or updates.findtext('type') != 'package':
        raise ValueError('Invalid package update XML or version mismatch')
    download = f'https://github.com/ridderr/Joomtable/releases/download/v{version}/pkg_joomtable_{version}.zip'
    if updates.findtext('./downloads/downloadurl') != download:
        raise ValueError('Update XML download URL does not match the package ZIP')
    if package_root.findtext('./updateservers/server') != 'https://ridderr.github.io/Joomtable/updates.xml':
        raise ValueError('Missing or incorrect package update server URL')
    for child in ('com_joomtable', 'plg_content_joomtable'):
        child_root = ET.parse(ROOT / child / 'joomtable.xml').getroot()
        if child_root.findtext('author') != 'Ruud de Ridder':
            raise ValueError(f'Unexpected author in {child}')

    declared = {element.text.strip(): element for element in package_root.findall('./files/file') if element.text}
    if set(declared) != set(PARTS):
        raise ValueError(f'Unexpected package members: {sorted(declared)}')
    expected = {'com_joomtable.zip': ('component', 'com_joomtable', None),
                'plg_content_joomtable.zip': ('plugin', 'joomtable', 'content')}
    contents = {}
    for filename, foldername in PARTS.items():
        entry = declared[filename]
        kind, identifier, group = expected[filename]
        if entry.get('type') != kind or entry.get('id') != identifier or entry.get('group') != group:
            raise ValueError(f'Unexpected package entry for {filename}')
        folder = ROOT / foldername
        child_version = manifest_version(folder / 'joomtable.xml')
        if child_version != version:
            raise ValueError(f'Version mismatch in {foldername}: {child_version} != {version}')
        files = [f for f in folder.rglob('*') if f.is_file()]
        if len(files) < 2:
            raise ValueError(f'Incomplete extension folder: {folder}')
        contents[filename] = archive_folder(folder)
        with ZipFile(BytesIO(contents[filename])) as nested:
            if nested.testzip() is not None:
                raise ValueError(f'Corrupt nested ZIP: {filename}')
            ET.fromstring(nested.read('joomtable.xml'))
    output_dir = ROOT / 'dist'
    output_dir.mkdir(exist_ok=True)
    output = output_dir / f'pkg_joomtable_{version}.zip'
    with ZipFile(output, 'w', ZIP_DEFLATED) as archive:
        archive.write(MANIFEST, MANIFEST.name)
        for filename, data in contents.items():
            archive.writestr(filename, data)
    with ZipFile(output) as archive:
        if archive.testzip() is not None:
            raise ValueError('Package ZIP validation failed')
    # Checksum belongs to the OUTER Joomla package ZIP, not its nested members.
    checksum = hashlib.sha256(output.read_bytes()).hexdigest()
    feed_path = ROOT / 'docs' / 'updates.xml'
    feed_text = feed_path.read_text(encoding='utf-8')
    feed_root = ET.fromstring(feed_text)
    feed_update = feed_root.find('update')
    if feed_update is None:
        raise ValueError('Missing update element')
    existing = feed_update.findtext('sha256')
    if existing is not None:
        existing = existing.strip()
        if not re.fullmatch(r'[0-9a-fA-F]{64}', existing):
            raise ValueError('Invalid existing SHA-256 checksum')
        if existing.lower() != checksum:
            raise ValueError(
                'Checksum differs from the recorded release. '
                'Update feed unchanged; verify the published ZIP before proceeding.'
            )
        print('Existing SHA-256 verified.')
    else:
        marker = '    <targetplatform'
        if feed_text.count(marker) != 1:
            raise ValueError('Cannot uniquely locate targetplatform; update feed unchanged')
        new_text = feed_text.replace(
            marker, f'    <sha256>{checksum}</sha256>\n' + marker, 1
        )
        ET.fromstring(new_text)
        feed_path.write_text(new_text, encoding='utf-8')
        print('SHA-256 added to update feed.')
    print(f'SHA-256: {checksum}')
    print(f'Created {output}')


if __name__ == '__main__':
    main()

