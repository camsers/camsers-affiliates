#!/usr/bin/env python3
"""Build gettext catalogs and the installable ZIP using Python's standard library."""
import gettext
import io
import json
from pathlib import Path
import re
import struct
import zipfile

ROOT = Path(__file__).resolve().parents[1]
SLUG = 'camsers-affiliates'


def quoted(value):
    return json.dumps(value, ensure_ascii=False)


def mo_bytes(messages):
    items = sorted(messages.items())
    originals = bytearray()
    translations = bytearray()
    original_table = []
    translation_table = []
    start = 28 + 16 * len(items)
    for original, translated in items:
        b = original.encode('utf-8')
        original_table.extend((len(b), start + len(originals)))
        originals.extend(b + b'\0')
        b = translated.encode('utf-8')
        translation_table.extend((len(b), len(translations)))
        translations.extend(b + b'\0')
    translation_table[1::2] = [start + len(originals) + n for n in translation_table[1::2]]
    values = [0x950412DE, 0, len(items), 28, 28 + 8 * len(items), 0, 0]
    return (struct.pack('<7I', *values)
            + struct.pack('<%dI' % len(original_table), *original_table)
            + struct.pack('<%dI' % len(translation_table), *translation_table)
            + originals + translations)


def build():
    source = (ROOT / (SLUG + '.php')).read_text(encoding='utf-8')
    version = re.search(r'^ \* Version: ([0-9.]+)$', source, re.M).group(1)
    constant = re.search(r"const VERSION = '([^']+)'", source).group(1)
    readme = (ROOT / 'readme.txt').read_text(encoding='utf-8')
    stable = re.search(r'^Stable tag: (.+)$', readme, re.M).group(1)
    if not (version == constant == stable):
        raise SystemExit('Plugin header, VERSION and stable tag must match.')

    # All gettext calls currently use literal single-quoted strings and this domain.
    pattern = r"\b(?:__|_e|esc_html__|esc_html_e|esc_attr__|esc_attr_e)\(\s*'((?:\\.|[^'\\])*)'\s*,\s*'camsers-affiliates'"
    entries = {}
    for match in re.finditer(pattern, source):
        value = match.group(1).replace("\\'", "'").replace('\\\\', '\\')
        line = source.count('\n', 0, match.start()) + 1
        entries.setdefault(value, []).append('%s.php:%d' % (SLUG, line))
    for header in ('Plugin Name', 'Description'):
        match = re.search(r'^ \* ' + re.escape(header) + r': (.+)$', source, re.M)
        entries.setdefault(match.group(1), []).append('%s.php:%d' % (SLUG, source.count('\n', 0, match.start()) + 1))

    lang = ROOT / 'languages'
    translations = json.loads((lang / 'lt_LT.json').read_text(encoding='utf-8'))
    missing = sorted(set(entries) - set(translations))
    obsolete = sorted(set(translations) - set(entries))
    if missing or obsolete or any(not value for value in translations.values()):
        raise SystemExit('Translation coverage mismatch: missing=%r obsolete=%r' % (missing, obsolete))
    header = ('Project-Id-Version: Camsers Affiliates %s\n'
              'MIME-Version: 1.0\nContent-Type: text/plain; charset=UTF-8\n'
              'Content-Transfer-Encoding: 8bit\nX-Domain: camsers-affiliates\n') % version
    pot = '# Camsers Affiliates translation template. GPL-2.0-or-later.\nmsgid ""\nmsgstr ' + quoted(header) + '\n\n'
    lt_header = header + ('Language: lt_LT\nLanguage-Team: Lithuanian\n'
                          'Plural-Forms: nplurals=3; plural=(n%10==1 && n%100!=11 ? 0 : n%10>=2 && (n%100<10 || n%100>=20) ? 1 : 2);\n')
    po = '# Lithuanian translation. GPL-2.0-or-later.\nmsgid ""\nmsgstr ' + quoted(lt_header) + '\n\n'
    for original, references in entries.items():
        prefix = '#: ' + ' '.join(references) + '\nmsgid ' + quoted(original) + '\nmsgstr '
        pot += prefix + '""\n\n'
        po += prefix + quoted(translations[original]) + '\n\n'
    (lang / (SLUG + '.pot')).write_text(pot, encoding='utf-8')
    (lang / (SLUG + '-lt_LT.po')).write_text(po, encoding='utf-8')
    compiled = mo_bytes({'': lt_header, **translations})
    catalog = gettext.GNUTranslations(io.BytesIO(compiled))
    for original, translated in translations.items():
        if catalog.gettext(original) != translated:
            raise SystemExit('MO round-trip failed: ' + original)
    (lang / (SLUG + '-lt_LT.mo')).write_bytes(compiled)

    excluded = [x.strip().rstrip('/') for x in (ROOT / '.distignore').read_text().splitlines() if x.strip() and not x.startswith('#')]
    target = ROOT / 'dist' / ('%s-%s.zip' % (SLUG, version))
    target.parent.mkdir(exist_ok=True)
    with zipfile.ZipFile(target, 'w', compression=zipfile.ZIP_DEFLATED, compresslevel=9) as archive:
        for path in sorted(ROOT.rglob('*')):
            if not path.is_file():
                continue
            relative = path.relative_to(ROOT).as_posix()
            if any(relative == entry or relative.startswith(entry + '/') for entry in excluded):
                continue
            if '__pycache__' in path.parts or path.suffix == '.pyc':
                continue
            info = zipfile.ZipInfo(SLUG + '/' + relative, (2026, 11, 21, 0, 0, 0))
            info.compress_type = zipfile.ZIP_DEFLATED
            info.external_attr = 0o100644 << 16
            archive.writestr(info, path.read_bytes())
    print('Built %s; %d translated strings.' % (target, len(entries)))


if __name__ == '__main__':
    build()
