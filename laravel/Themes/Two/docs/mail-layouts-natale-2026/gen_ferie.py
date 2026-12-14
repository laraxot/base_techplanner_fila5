"""Layout 8 «ferie»: auguri di Sottana Service con la mascotte che chiude lo studio e le date delle ferie.

Testo dal vecchio christmas-sottana.html (auguri dello staff, informazioni chiusura ufficio), riscritto
email-safe. Date confermate da Marco il 14/12/2026: in ferie fino a mercoledì 6 gennaio, si torna giovedì 7.
I nomi dei giorni si calcolano dalle date, non si scrivono a mano.
Uso: python3 gen_ferie.py <cartella mail-layouts> <cartella christmas-2026>
"""
import datetime as dt
import pathlib
import sys
from urllib.parse import quote

from gen_layouts import (ASSET, SANS, V_BLUE, V_BODY, V_CSS, V_INK, V_MUTED, V_RED, WRAP_CLOSE, body_slot, button, footer, mailto,
                         head, icon, v_header, v_hero, wrap_open)

OUT, ASSETS = pathlib.Path(sys.argv[1]), pathlib.Path(sys.argv[2])
FROM, TO, BACK = dt.date(2026, 12, 24), dt.date(2027, 1, 6), dt.date(2027, 1, 7)
DAYS = ['lunedì', 'martedì', 'mercoledì', 'giovedì', 'venerdì', 'sabato', 'domenica']
MONTHS = ['gennaio', 'febbraio', 'marzo', 'aprile', 'maggio', 'giugno', 'luglio', 'agosto', 'settembre', 'ottobre', 'novembre', 'dicembre']
assert BACK == TO + dt.timedelta(days=1)

def long(d, year=False):
    return f'{DAYS[d.weekday()]} {d.day} {MONTHS[d.month - 1]}' + (f' {d.year}' if year else '')

LAST_OPEN = FROM - dt.timedelta(days=1)
PRE = f'Auguri di buone feste! Siamo in ferie da {long(FROM)} a {long(TO)}: ci rivediamo {long(BACK, True)}.'
NOTE = f'''Layout «ferie» 2026 di Sottana Service — generato da Themes/Two/docs/mail-layouts-natale-2026/gen_ferie.py (ADR Notify 0008).
  Ferie: {FROM:%d/%m/%Y} – {TO:%d/%m/%Y} compresi, rientro {BACK:%d/%m/%Y}. Unica variabile Mustache: il segnaposto body con tre graffe.
  Email-safe: tabelle, stili inline, immagini PNG/GIF generate da SVG (Gmail e Outlook non mostrano SVG).'''

ICS_NAME = 'ferie-natale-2026.ics'
SUMMARY = 'Sottana Service in ferie'
DETAILS = f'In ferie fino a {long(TO, True)}, ci rivediamo {long(BACK, True)}. studio@sottana.com - 041 455552'
GCAL = ('https://calendar.google.com/calendar/render?action=TEMPLATE&amp;text=' + quote(SUMMARY)
        + f'&amp;dates={FROM:%Y%m%d}/{BACK:%Y%m%d}&amp;details=' + quote(DETAILS) + '&amp;location=' + quote('Mogliano Veneto (TV)'))
OUTLOOK = ('https://outlook.live.com/calendar/0/action/compose?subject=' + quote(SUMMARY)
           + f'&amp;startdt={FROM:%Y-%m-%d}&amp;enddt={BACK:%Y-%m-%d}&amp;allday=true&amp;body=' + quote(DETAILS))
GOLD, GREEN = '#b8892b', '#1f7a50'

ICS = '\r\n'.join([
    'BEGIN:VCALENDAR', 'VERSION:2.0', 'PRODID:-//Sottana Service//Ferie Natale 2026//IT', 'CALSCALE:GREGORIAN', 'METHOD:PUBLISH',
    'BEGIN:VEVENT', 'UID:ferie-natale-2026@sottana.com', 'DTSTAMP:20261214T120000Z',
    f'DTSTART;VALUE=DATE:{FROM:%Y%m%d}', f'DTEND;VALUE=DATE:{BACK:%Y%m%d}', f'SUMMARY:{SUMMARY}',
    f'DESCRIPTION:Sottana Service è in ferie da {long(FROM, True)} a {long(TO, True)} compresi. Ci rivediamo {long(BACK, True)}.'
    '\\nPer scriverci: studio@sottana.com\\, tel. 041 455552.',
    'LOCATION:Via Augusto Vanzo 86 A\\, 31021 Mogliano Veneto (TV)', 'URL:https://sottana.com', 'TRANSP:TRANSPARENT',
    'END:VEVENT', 'END:VCALENDAR', ''])


def title():
    return f'''<tr>
  <td class="px" align="center" style="padding:34px 48px 0 48px;font-family:{SANS};">
    <table role="presentation" cellpadding="0" cellspacing="0" border="0" align="center"><tr>
      <td style="padding-right:10px;">{icon('holly', 22)}</td>
      <td class="t-red" style="font-size:13px;line-height:18px;font-weight:bold;letter-spacing:3px;text-transform:uppercase;color:{V_RED};">Buone feste</td>
      <td style="padding-left:10px;">{icon('holly', 22)}</td>
    </tr></table>
    <h1 class="h1 t-strong" style="margin:14px 0 0 0;font-family:Georgia,'Times New Roman',serif;font-size:34px;line-height:42px;font-weight:bold;color:{V_INK};">Auguri di buone feste!</h1>
    <p class="t-body" style="margin:14px 0 0 0;font-size:17px;line-height:27px;color:{V_BODY};">Lo staff di Sottana Service augura a tutti voi<br class="hide-sm"> e alle vostre famiglie <strong class="t-strong" style="color:{V_INK};">felici feste natalizie</strong><br class="hide-sm"> e un sereno 2027.</p>
  </td>
</tr>'''


def tile(label, d, color, cls):
    """Foglio di calendario: etichetta, giorno della settimana, numero, mese e anno. Testo vero, leggibile anche senza immagini."""
    return f'''<td class="stack" width="31%" valign="top" style="padding:0;">
  <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" class="bg-card" style="background-color:#ffffff;border:1px solid #dbe4ee;border-radius:12px;">
    <tr><td align="center" style="background-color:{color};border-radius:11px 11px 0 0;padding:7px 6px;font-family:{SANS};font-size:12px;line-height:16px;font-weight:bold;letter-spacing:1px;text-transform:uppercase;color:#ffffff;">{label}</td></tr>
    <tr><td align="center" style="padding:10px 6px 12px 6px;font-family:{SANS};">
      <p class="t-muted" style="margin:0;font-size:14px;line-height:18px;color:{V_MUTED};">{DAYS[d.weekday()]}</p>
      <p class="{cls}" style="margin:2px 0;font-family:Georgia,'Times New Roman',serif;font-size:40px;line-height:44px;font-weight:bold;color:{color};">{d.day}</p>
      <p class="t-strong" style="margin:0;font-size:14px;line-height:18px;font-weight:bold;color:{V_INK};">{MONTHS[d.month - 1]} {d.year}</p>
    </td></tr>
  </table>
</td>'''


def arrow(char):
    return f'<td class="hide-sm" width="3%" align="center" valign="middle" style="font-family:{SANS};font-size:20px;line-height:20px;color:#94a3b8;">{char}</td>'


def closure():
    tel = f'<a href="tel:+39041455552" class="t-link" style="color:{V_BLUE};text-decoration:none;font-weight:bold;">041 455552</a>'
    mail = f'<a href="mailto:studio@sottana.com" class="t-link" style="color:{V_BLUE};text-decoration:none;font-weight:bold;">studio@sottana.com</a>'
    a = lambda href, label: f'<a href="{href}" class="t-link" style="color:{V_BLUE};text-decoration:underline;font-weight:bold;">{label}</a>'
    return f'''<tr>
  <td class="px" style="padding:30px 32px 0 32px;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" class="bg-soft" style="background-color:#f4f7fb;border:1px solid #e2ebf3;border-radius:16px;">
      <tr><td style="padding:22px 18px 4px 18px;font-family:{SANS};" align="center">
        <p class="t-link" style="margin:0;font-size:12px;line-height:16px;font-weight:bold;letter-spacing:2px;text-transform:uppercase;color:{V_BLUE};">Informazioni chiusura ufficio</p>
        <h2 class="t-strong" style="margin:6px 0 0 0;font-size:22px;line-height:29px;font-weight:800;color:{V_INK};">L'ufficio va in ferie</h2>
      </td></tr>
      <tr><td class="cal-pad" style="padding:16px 14px 6px 14px;">
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0"><tr>
          {tile('Chiuso dal', FROM, V_RED, 't-red')}
          {arrow('&rarr;')}
          {tile('Fino al', TO, V_RED, 't-red')}
          {arrow('&rarr;')}
          {tile('Ci rivediamo', BACK, GREEN, 't-green')}
        </tr></table>
      </td></tr>
      <tr><td class="t-muted" align="center" style="padding:14px 24px 6px 24px;font-family:{SANS};font-size:14px;line-height:21px;color:{V_MUTED};">
        Fino a {long(LAST_OPEN)} ci trovi al {tel}.<br>Durante le ferie scrivici a {mail}: leggiamo tutto e ti rispondiamo al rientro.
      </td></tr>
      <tr><td style="padding:10px 18px 20px 18px;">
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" class="bg-card" style="background-color:#ffffff;border:1px solid #dbe4ee;border-radius:12px;"><tr>
          <td width="44" valign="middle" style="padding:12px 0 12px 14px;">{icon('calendar-check', 28)}</td>
          <td valign="middle" class="t-body" style="padding:12px 14px;font-family:{SANS};font-size:14px;line-height:21px;color:{V_BODY};">
            <strong class="t-strong" style="color:{V_INK};">Segna le date nel tuo calendario:</strong><br>
            {a(GCAL, 'Google')} &nbsp;·&nbsp; {a(OUTLOOK, 'Outlook')} &nbsp;·&nbsp; {a(ASSET + '/' + ICS_NAME, 'Apple e altri (.ics)')}
          </td>
        </tr></table>
      </td></tr>
    </table>
  </td>
</tr>'''


def checkup():
    """Lo scadenzario (dalla checklist del layout 6): l'unico invito all'azione, con una email già scritta."""
    booking = mailto('Controlli di inizio 2027',
                     'Buongiorno,\n\nvorrei programmare i controlli in scadenza a gennaio o febbraio 2027 (RX / elettromedicali).\n\n'
                     'Studio:\nTelefono:\nPeriodo preferito:\n\nGrazie')
    return f'''<tr>
  <td class="px" style="padding:22px 32px 0 32px;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" class="bg-soft" style="background-color:#fbf7ee;border:1px solid #efe2c4;border-radius:16px;">
      <tr><td style="padding:20px 20px 4px 20px;">
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0"><tr>
          <td width="52" valign="top" style="padding:0 14px 0 0;">
            <table role="presentation" cellpadding="0" cellspacing="0" border="0"><tr><td class="bg-icon" style="background-color:#ffffff;border-radius:12px;padding:8px;">{icon('clock-gold', 28)}</td></tr></table>
          </td>
          <td valign="top" style="padding:2px 0 0 0;font-family:{SANS};">
            <p class="t-strong" style="margin:0;font-size:17px;line-height:24px;font-weight:bold;color:{V_INK};">Dai uno sguardo allo scadenzario</p>
            <p class="t-body" style="margin:4px 0 0 0;font-size:15px;line-height:23px;color:{V_BODY};">Verifiche RX o elettromedicali in scadenza a gennaio o febbraio? Scrivici ora: le mettiamo in agenda dal rientro, così l'anno nuovo parte senza pensieri.</p>
          </td>
        </tr></table>
      </td></tr>
      <tr><td align="center" style="padding:16px 20px 8px 20px;">{button('Prenota i controlli di inizio anno', booking, V_BLUE, width=300)}</td></tr>
      <tr><td class="t-muted" align="center" style="padding:0 20px 18px 20px;font-family:{SANS};font-size:13px;line-height:19px;color:{V_MUTED};">Si apre una email già scritta: basta completarla.</td></tr>
    </table>
  </td>
</tr>'''


def signature():
    return f'''<tr>
  <td class="px" align="center" style="padding:30px 48px 36px 48px;font-family:{SANS};">
    <p class="t-body" style="margin:0;font-size:16px;line-height:25px;color:{V_BODY};">Grazie per la fiducia di quest'anno: è stato un piacere lavorare con voi.</p>
    <p class="t-strong" style="margin:14px 0 0 0;font-family:Georgia,'Times New Roman',serif;font-size:19px;line-height:26px;font-style:italic;color:{V_INK};">A presto, e ancora tanti auguri!</p>
    <p class="t-muted" style="margin:6px 0 0 0;font-size:14px;line-height:20px;color:{V_MUTED};">Lo staff di Sottana Service</p>
  </td>
</tr>'''


def ferie():
    rows = '\n'.join([
        v_hero('elephant-santa-ferie.gif', "L'elefantino di Sottana Service, con cappello da Babbo Natale, gira la chiave nella porta dello studio "
               'in una sera di neve. Sul cartello: chiuso fino al 6 gennaio.'),
        title(),
        body_slot(V_BODY, pad='20px 48px 0 48px'),
        closure(),
        checkup(),
        signature(),
    ])
    return head('Auguri di buone feste — Sottana Service', V_CSS,
                note=NOTE) + wrap_open('#eef3f8', pre=PRE) + v_header('Buone feste 2026') + f'''          <tr>
            <td class="bg-card" style="background-color:#ffffff;border-radius:16px;">
              <div role="article" aria-roledescription="email" lang="it">
              <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
{rows}
              </table>
              </div>
            </td>
          </tr>
''' + footer('#55657a', V_BLUE) + WRAP_CLOSE


(OUT / 'natale-2026-8-ferie.html').write_text(ferie())
(ASSETS / ICS_NAME).write_bytes(ICS.encode())
print('natale-2026-8-ferie.html', len(ferie()), '·', ICS_NAME)
