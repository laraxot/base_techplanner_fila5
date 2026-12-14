"""Genera i 5 layout natalizi 2026 di Sottana Service (Themes/Two/resources/mail-layouts).

Una sola fonte per date, contatti, footer e dark mode: i file prodotti sono HTML autonomi
(HtmlLayoutPathSelect elenca i .html della cartella). Regole email-safe: tabelle, stili inline,
nessun SVG/emoji nel contenuto essenziale, immagini PNG/GIF con alt, condizionali Outlook.
"""
import calendar, datetime as dt, pathlib, sys

OUT = pathlib.Path(sys.argv[1])
ASSET = 'https://sottana.com/themes/Two/images/mail/christmas-2026'
ICON = ASSET + '/icons'
CLOSE_FROM, CLOSE_TO, REOPEN = dt.date(2026, 12, 24), dt.date(2027, 1, 6), dt.date(2027, 1, 7)
PREHEADER = ('Auguri di buone feste! Lo studio resta chiuso da giovedì 24 dicembre a mercoledì 6 gennaio: '
             'ci rivediamo giovedì 7 gennaio 2027.')
SANS = 'Arial,Helvetica,sans-serif'
SERIF = "'Playfair Display',Georgia,'Times New Roman',serif"

NOTE = '''Layout natalizio 2026 di Sottana Service — generato, vedi Modules/Notify/docs/adr/0008-seasonal-mail-layouts-are-email-safe.md.
  Chiusura: 24/12/2026 – 06/01/2027, riapertura 07/01/2027. Unica variabile Mustache: il segnaposto body con tre graffe (MailTemplate.html_template).
  Email-safe: tabelle, stili inline, immagini PNG/GIF generate da SVG (Gmail e Outlook non mostrano SVG).'''

def head(title, css, fonts=False, note=None):
    font_link = ('<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;1,500&display=swap" rel="stylesheet">'
                 if fonts else '')
    return f'''<!DOCTYPE html>
<html lang="it" xmlns="http://www.w3.org/1999/xhtml" xmlns:v="urn:schemas-microsoft-com:vml" xmlns:o="urn:schemas-microsoft-com:office:office">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="x-apple-disable-message-reformatting">
<meta name="format-detection" content="telephone=no, date=no, address=no, email=no">
<meta name="color-scheme" content="light dark">
<meta name="supported-color-schemes" content="light dark">
<title>{title}</title>
<!--
  {note or NOTE}
-->
{font_link}
<!--[if mso]>
<noscript><xml><o:OfficeDocumentSettings><o:PixelsPerInch>96</o:PixelsPerInch></o:OfficeDocumentSettings></xml></noscript>
<style>table,td,div,h1,h2,p,a,span{{font-family:Arial,Helvetica,sans-serif !important}}</style>
<![endif]-->
<style>
  body {{ margin:0; padding:0; width:100% !important; -webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; }}
  img {{ border:0; line-height:100%; outline:none; text-decoration:none; -ms-interpolation-mode:bicubic; }}
  table {{ border-collapse:collapse; mso-table-lspace:0; mso-table-rspace:0; }}
  .body-copy p {{ margin:0 0 14px 0; }}
  .body-copy p:last-child {{ margin-bottom:0; }}
  @media screen and (max-width:620px) {{
    .container {{ width:100% !important; }}
    .px {{ padding-left:22px !important; padding-right:22px !important; }}
    .h1 {{ font-size:28px !important; line-height:34px !important; }}
    .stack {{ display:block !important; width:100% !important; padding:0 0 10px 0 !important; }}
    .hide-sm {{ display:none !important; }}
    .btn a {{ display:block !important; }}
    .cal-pad {{ padding:14px 6px 4px 6px !important; }}
  }}
{css}
</style>
</head>
'''

def preheader(bg, text=None):
    pad = '&#8199;&#847; ' * 14
    return f'''  <div style="display:none;max-height:0;overflow:hidden;mso-hide:all;font-size:1px;line-height:1px;color:{bg};opacity:0;">{text or PREHEADER} {pad}</div>
'''

def wrap_open(bg, cls='bg-page', pre=None):
    return f'''<body class="{cls}" style="margin:0;padding:0;background-color:{bg};">
{preheader(bg, pre)}  <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" class="{cls}" style="background-color:{bg};">
    <tr>
      <td align="center" style="padding:28px 12px;">
        <!--[if mso]><table role="presentation" width="600" cellpadding="0" cellspacing="0" border="0"><tr><td><![endif]-->
        <table role="presentation" width="600" cellpadding="0" cellspacing="0" border="0" class="container" style="width:600px;max-width:600px;">
'''

WRAP_CLOSE = '''        </table>
        <!--[if mso]></td></tr></table><![endif]-->
      </td>
    </tr>
  </table>
</body>
</html>
'''

def button(label, href, bg, fg='#ffffff', radius='999px', width=240):
    arc = '50%' if radius == '999px' else '12%'
    return f'''<table role="presentation" cellpadding="0" cellspacing="0" border="0" class="btn" align="center">
  <tr>
    <td align="center" style="border-radius:{radius};background-color:{bg};">
      <!--[if mso]>
      <v:roundrect xmlns:v="urn:schemas-microsoft-com:vml" href="{href}" style="height:46px;v-text-anchor:middle;width:{width}px;" arcsize="{arc}" stroke="f" fillcolor="{bg}">
        <center style="color:{fg};font-family:Arial,sans-serif;font-size:16px;font-weight:bold;">{label}</center>
      </v:roundrect>
      <![endif]-->
      <!--[if !mso]><!-->
      <a href="{href}" style="display:inline-block;padding:13px 30px;font-family:{SANS};font-size:16px;line-height:20px;font-weight:bold;color:{fg};text-decoration:none;border-radius:{radius};background-color:{bg};">{label}</a>
      <!--<![endif]-->
    </td>
  </tr>
</table>'''

def footer(muted, link, strong=''):
    return f'''          <tr>
            <td class="px t-muted" align="center" style="padding:22px 24px 8px 24px;font-family:{SANS};font-size:12px;line-height:18px;color:{muted};">
              <strong class="t-strong" style="{strong}">Sottana Service di Sottana Marco</strong><br>
              Via Augusto Vanzo 86 A · 31021 Mogliano Veneto (TV) · P.IVA 05532540266<br>
              <a href="https://sottana.com" class="t-link" style="color:{link};text-decoration:none;">sottana.com</a>
              &nbsp;·&nbsp; <a href="mailto:studio@sottana.com" class="t-link" style="color:{link};text-decoration:none;">studio@sottana.com</a>
              &nbsp;·&nbsp; <a href="tel:+39041455552" class="t-link" style="color:{link};text-decoration:none;">041 455552</a>
            </td>
          </tr>
          <tr>
            <td class="px t-muted" align="center" style="padding:6px 24px 0 24px;font-family:{SANS};font-size:11px;line-height:16px;color:{muted};">
              Ricevi questa email perché sei cliente di Sottana Service.
            </td>
          </tr>
'''

def body_slot(color, pad='18px 48px 8px 48px', font=SANS, size=16, lh=26):
    return f'''<tr>
  <td class="px body-copy t-body" style="padding:{pad};font-family:{font};font-size:{size}px;line-height:{lh}px;color:{color};">
    {{{{{{ body }}}}}}
  </td>
</tr>'''

def icon(name, size=24, alt=''):
    return f'<img src="{ICON}/{name}.png" width="{size}" height="{size}" alt="{alt}" style="display:block;width:{size}px;height:{size}px;">'

def dark_css(page, card, soft, strong, body, muted, link, extra=''):
    return f'''  @media (prefers-color-scheme: dark) {{
    .bg-page {{ background-color:{page} !important; }}
    .bg-card {{ background-color:{card} !important; }}
    .bg-soft {{ background-color:{soft} !important; border-color:{soft} !important; }}
    .t-strong {{ color:{strong} !important; }}
    .t-body {{ color:{body} !important; }}
    .t-muted {{ color:{muted} !important; }}
    .t-link {{ color:{link} !important; }}
{extra}  }}
  [data-ogsc] .t-strong {{ color:{strong} !important; }}
  [data-ogsc] .t-body {{ color:{body} !important; }}
  [data-ogsc] .t-link {{ color:{link} !important; }}
  [data-ogsb] .bg-page {{ background-color:{page} !important; }}
  [data-ogsb] .bg-card {{ background-color:{card} !important; }}
  [data-ogsb] .bg-soft {{ background-color:{soft} !important; }}'''

PHONE_LINE = 'oppure chiamaci al <a href="tel:+39041455552" class="t-link" style="color:{c};text-decoration:none;font-weight:bold;">041 455552</a> fino a mercoledì 23 dicembre'
WRITE_US = 'Nel frattempo puoi scriverci quando vuoi: leggeremo tutto e ti risponderemo al rientro.'

# --------------------------------------------------------------------------- 1. mascotte
def mascotte():
    blue, ink, body, muted = '#0071b0', '#0f2537', '#334155', '#5b6b7b'
    css = '''  .twinkle { animation:twinkle 2.4s ease-in-out infinite; transform-origin:center; transform-box:fill-box; }
  .twinkle.d1 { animation-delay:-.8s; } .twinkle.d2 { animation-delay:-1.6s; }
  @keyframes twinkle { 0%,100% { opacity:.35; transform:scale(.8) rotate(0deg); } 50% { opacity:1; transform:scale(1.1) rotate(30deg); } }
  @media (prefers-reduced-motion: reduce) { .twinkle { animation:none !important; } }
''' + dark_css('#0f1b26', '#16263a', '#1d3249', '#f1f5f9', '#cbd5e1', '#94a3b8', '#7cc4f0', '    .t-red { color:#ff8a93 !important; }\n')
    chip = lambda label, day, sub: f'''<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" class="bg-card" style="background-color:#ffffff;border:1px solid #cfe3f1;border-radius:10px;">
  <tr><td align="center" style="padding:12px 8px;font-family:{SANS};">
    <p class="t-muted" style="margin:0;font-size:12px;line-height:16px;color:{muted};">{label}</p>
    <p class="t-strong" style="margin:2px 0 0 0;font-size:22px;line-height:28px;font-weight:800;color:{ink};">{day}</p>
    <p class="t-muted" style="margin:0;font-size:13px;line-height:18px;color:{muted};">{sub}</p>
  </td></tr>
</table>'''
    return head('Buone feste da Sottana Service', css) + wrap_open('#eef3f8') + f'''          <tr>
            <td class="px" style="padding:0 8px 16px 8px;">
              <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0"><tr>
                <td align="left"><a href="https://sottana.com" style="text-decoration:none;"><span style="display:inline-block;background-color:{blue};color:#ffffff;font-family:{SANS};font-size:15px;font-weight:bold;letter-spacing:2px;padding:8px 14px;border-radius:6px;">SOTTANA</span></a></td>
                <td align="right" class="t-muted" style="font-family:{SANS};font-size:13px;color:{muted};">Buone feste 2026</td>
              </tr></table>
            </td>
          </tr>
          <tr>
            <td class="bg-card" style="background-color:#ffffff;border-radius:16px;">
              <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                <tr>
                  <td style="background-color:#0b5a8f;border-radius:16px 16px 0 0;line-height:0;font-size:0;">
                    <img src="{ASSET}/elephant-santa.gif" width="600" height="320" alt="L'elefantino di Sottana Service, con cappello da Babbo Natale e sciarpa, saluta sotto la neve." style="display:block;width:100%;max-width:600px;height:auto;border-radius:16px 16px 0 0;background-color:#0b5a8f;color:#ffffff;font-family:{SANS};font-size:16px;line-height:22px;">
                  </td>
                </tr>
                <tr>
                  <td class="px" align="center" style="padding:34px 48px 6px 48px;font-family:{SANS};">
                    <p class="t-red" style="margin:0 0 8px 0;font-size:13px;line-height:18px;font-weight:bold;letter-spacing:3px;text-transform:uppercase;color:#c22735;">Buone feste</p>
                    <h1 class="h1 t-strong" style="margin:0;font-size:32px;line-height:40px;font-weight:800;color:{ink};">Un caro augurio da tutti noi</h1>
                  </td>
                </tr>
                <!--[if !mso]><!-->
                <tr>
                  <td align="center" style="padding:10px 0 0 0;line-height:0;font-size:0;">
                    <svg width="96" height="20" viewBox="0 0 96 20" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false"><g fill="#ffd166"><path class="twinkle" d="M18 2l2 6 6 2-6 2-2 6-2-6-6-2 6-2z"/><path class="twinkle d1" fill="#c22735" d="M48 0l2.6 7.4L58 10l-7.4 2.6L48 20l-2.6-7.4L38 10l7.4-2.6z"/><path class="twinkle d2" d="M78 2l2 6 6 2-6 2-2 6-2-6-6-2 6-2z"/></g></svg>
                  </td>
                </tr>
                <!--<![endif]-->
                {body_slot(body)}
                <tr>
                  <td class="px" style="padding:22px 48px 8px 48px;">
                    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" class="bg-soft" style="background-color:#f2f8fc;border:1px solid #cfe3f1;border-radius:14px;">
                      <tr>
                        <td style="padding:22px 22px 8px 22px;font-family:{SANS};">
                          <table role="presentation" cellpadding="0" cellspacing="0" border="0"><tr>
                            <td valign="middle" style="padding-right:10px;">{icon('calendar-blue', 28)}</td>
                            <td valign="middle"><p class="t-link" style="margin:0;font-size:12px;line-height:16px;font-weight:bold;letter-spacing:2px;text-transform:uppercase;color:{blue};">Chiusura per le feste</p>
                              <p class="t-strong" style="margin:2px 0 0 0;font-size:19px;line-height:26px;font-weight:bold;color:{ink};">Lo studio resta chiuso per due settimane</p></td>
                          </tr></table>
                          <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin-top:16px;"><tr>
                            <td class="stack" width="45%" valign="top">{chip('dal', '24 dicembre', 'giovedì · 2026')}</td>
                            <td class="hide-sm t-link" width="10%" align="center" valign="middle" style="font-family:{SANS};font-size:22px;color:{blue};">&rarr;</td>
                            <td class="stack" width="45%" valign="top">{chip('al', '6 gennaio', 'mercoledì · 2027')}</td>
                          </tr></table>
                        </td>
                      </tr>
                      <tr>
                        <td style="padding:8px 22px 22px 22px;font-family:{SANS};">
                          <p class="t-body" style="margin:0;font-size:15px;line-height:23px;color:{body};"><strong class="t-strong" style="color:{ink};">Ci rivediamo giovedì 7 gennaio 2027.</strong> {WRITE_US}</p>
                        </td>
                      </tr>
                    </table>
                  </td>
                </tr>
                <tr><td class="px" align="center" style="padding:26px 48px 10px 48px;">{button('Scrivici una email', 'mailto:studio@sottana.com', blue)}</td></tr>
                <tr><td class="px t-muted" align="center" style="padding:6px 48px 34px 48px;font-family:{SANS};font-size:14px;line-height:20px;color:{muted};">{PHONE_LINE.format(c=blue)}</td></tr>
                <tr>
                  <td class="px" style="padding:0 48px 36px 48px;font-family:{SANS};">
                    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="border-top:1px solid #e2e8f0;"><tr>
                      <td class="t-body" style="padding-top:22px;font-size:15px;line-height:23px;color:{body};">
                        Grazie per la fiducia che ci hai dato quest'anno.<br>Che le feste ti portino serenità, e il nuovo anno tante soddisfazioni.<br><br>
                        <span class="t-strong" style="font-weight:bold;color:{ink};">Marco Sottana</span><br>
                        <span class="t-muted" style="font-size:13px;color:{muted};">Sottana Service · radioprotezione e sicurezza degli elettromedicali</span>
                      </td>
                    </tr></table>
                  </td>
                </tr>
              </table>
            </td>
          </tr>
''' + footer('#55657a', blue) + WRAP_CLOSE

# --------------------------------------------------------------------------- 2. biglietto
def biglietto():
    green, gold, red, cream, ink, body = '#123d2e', '#8a6420', '#b51b2a', '#fbf7ef', '#1d2a24', '#3c4a43'
    css = '''  .serif { font-family:'Playfair Display',Georgia,'Times New Roman',serif !important; }
''' + dark_css('#0b241b', '#16352a', '#1e4436', '#f6efe1', '#d9d2c3', '#a9b8ae', '#e6c27a', '    .t-gold { color:#e6c27a !important; }\n')
    return head('Auguri di buone feste — Sottana Service', css, fonts=True) + wrap_open(green) + f'''          <tr>
            <td align="center" style="padding:4px 0 18px 0;font-family:{SANS};font-size:12px;letter-spacing:4px;text-transform:uppercase;color:#e6c27a;">Sottana Service · Natale 2026</td>
          </tr>
          <tr>
            <td class="bg-card" style="background-color:{cream};border-radius:6px;border-top:6px solid {red};">
              <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                <tr>
                  <td class="px" align="center" style="padding:40px 48px 8px 48px;">
                    <img src="{ICON}/wreath.png" width="150" height="150" alt="Una corona natalizia di rami verdi con bacche rosse e un fiocco." style="display:block;width:150px;height:150px;margin:0 auto;">
                  </td>
                </tr>
                <tr>
                  <td class="px" align="center" style="padding:18px 48px 0 48px;">
                    <p class="t-gold" style="margin:0 0 6px 0;font-family:{SANS};font-size:12px;line-height:16px;letter-spacing:4px;text-transform:uppercase;color:{gold};">Con gratitudine</p>
                    <h1 class="h1 serif t-strong" style="margin:0;font-family:{SERIF};font-size:40px;line-height:46px;font-weight:700;color:{green};">Buone Feste</h1>
                    <table role="presentation" cellpadding="0" cellspacing="0" border="0" align="center" style="margin:18px auto 0 auto;"><tr>
                      <td width="56" style="border-top:1px solid {gold};font-size:0;line-height:0;">&nbsp;</td>
                      <td style="padding:0 10px;line-height:0;">{icon('star-gold', 16)}</td>
                      <td width="56" style="border-top:1px solid {gold};font-size:0;line-height:0;">&nbsp;</td>
                    </tr></table>
                  </td>
                </tr>
                {body_slot(body, pad='22px 56px 6px 56px', font=SANS, size=16, lh=27)}
                <tr>
                  <td class="px" style="padding:24px 56px 8px 56px;">
                    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" class="bg-soft" style="background-color:#f3ecdd;border-radius:6px;">
                      <tr>
                        <td align="center" style="padding:22px 18px;font-family:{SANS};">
                          <p class="t-gold" style="margin:0 0 8px 0;font-size:12px;line-height:16px;letter-spacing:3px;text-transform:uppercase;color:{gold};">Lo studio chiude per le feste</p>
                          <p class="serif t-strong" style="margin:0;font-family:{SERIF};font-size:24px;line-height:32px;font-weight:700;color:{green};">24 dicembre 2026 &ndash; 6 gennaio 2027</p>
                          <p class="t-body" style="margin:10px 0 0 0;font-size:15px;line-height:23px;color:{body};">Riapriamo <strong class="t-strong" style="color:{ink};">giovedì 7 gennaio</strong>. {WRITE_US}</p>
                        </td>
                      </tr>
                    </table>
                  </td>
                </tr>
                <tr><td class="px" align="center" style="padding:26px 48px 8px 48px;">{button('Scrivici una email', 'mailto:studio@sottana.com', green, radius='4px')}</td></tr>
                <tr><td class="px t-muted" align="center" style="padding:6px 48px 30px 48px;font-family:{SANS};font-size:14px;line-height:20px;color:#56635b;">{PHONE_LINE.format(c=green)}</td></tr>
                <tr>
                  <td class="px" align="center" style="padding:0 48px 40px 48px;">
                    <p class="serif t-strong" style="margin:0;font-family:{SERIF};font-size:20px;line-height:28px;font-style:italic;font-weight:500;color:{green};">Marco Sottana</p>
                    <p class="t-muted" style="margin:4px 0 0 0;font-family:{SANS};font-size:13px;line-height:18px;color:#56635b;">Sottana Service</p>
                  </td>
                </tr>
              </table>
            </td>
          </tr>
''' + footer('#a9b8ae', '#e6c27a', 'color:#e6c27a;') + WRAP_CLOSE

# --------------------------------------------------------------------------- 3. lettera
def lettera():
    paper, ink, body, accent, muted = '#fffdf8', '#2a2722', '#3b3833', '#9a2a2a', '#7a756c'
    css = '''  .serif { font-family:'Playfair Display',Georgia,'Times New Roman',serif !important; }
''' + dark_css('#1a1815', '#24211d', '#2e2a25', '#f4efe6', '#d6d0c4', '#a39d92', '#e8a6a6', '    .t-accent { color:#e8a6a6 !important; }\n')
    return head('Una lettera per le feste — Sottana Service', css, fonts=True) + wrap_open('#efe9df') + f'''          <tr>
            <td class="bg-card" style="background-color:{paper};border:1px solid #e4dccd;border-radius:4px;">
              <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                <tr>
                  <td class="px" style="padding:36px 56px 0 56px;">
                    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0"><tr>
                      <td valign="middle"><img src="{ICON}/holly.png" width="72" height="48" alt="" style="display:block;width:72px;height:48px;"></td>
                      <td align="right" valign="middle" class="t-muted" style="font-family:{SANS};font-size:13px;line-height:18px;color:{muted};">Mogliano Veneto, dicembre 2026</td>
                    </tr></table>
                  </td>
                </tr>
                <tr>
                  <td class="px" style="padding:26px 56px 0 56px;">
                    <h1 class="h1 serif t-strong" style="margin:0;font-family:{SERIF};font-size:30px;line-height:38px;font-weight:700;color:{ink};">Due righe prima delle feste</h1>
                  </td>
                </tr>
                {body_slot(body, pad='18px 56px 4px 56px', font="Georgia,'Times New Roman',serif", size=17, lh=29)}
                <tr>
                  <td class="px t-body" style="padding:14px 56px 0 56px;font-family:Georgia,'Times New Roman',serif;font-size:17px;line-height:29px;color:{body};">
                    Ti auguro di passare giorni sereni con le persone a cui tieni, e di cominciare il 2027 con energia.
                  </td>
                </tr>
                <tr>
                  <td class="px" style="padding:26px 56px 0 56px;">
                    <p class="serif t-strong" style="margin:0;font-family:{SERIF};font-size:22px;line-height:28px;font-style:italic;font-weight:500;color:{ink};">Marco Sottana</p>
                    <p class="t-muted" style="margin:4px 0 0 0;font-family:{SANS};font-size:13px;line-height:18px;color:{muted};">Sottana Service</p>
                  </td>
                </tr>
                <tr>
                  <td class="px" style="padding:30px 56px 40px 56px;">
                    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" class="bg-soft" style="background-color:#f7f1e6;border-left:3px solid {accent};">
                      <tr>
                        <td style="padding:18px 20px;font-family:{SANS};font-size:15px;line-height:24px;color:{body};" class="t-body">
                          <strong class="t-accent" style="color:{accent};">P.S.</strong> Lo studio resta chiuso
                          <strong class="t-strong" style="color:{ink};">da giovedì 24 dicembre 2026 a mercoledì 6 gennaio 2027</strong> e riapre giovedì 7 gennaio.
                          Fino a mercoledì 23 ci trovi al <a href="tel:+39041455552" class="t-link" style="color:{accent};text-decoration:none;font-weight:bold;">041 455552</a>;
                          durante la chiusura scrivici a <a href="mailto:studio@sottana.com" class="t-link" style="color:{accent};text-decoration:none;font-weight:bold;">studio@sottana.com</a>, ti risponderemo al rientro.
                        </td>
                      </tr>
                    </table>
                  </td>
                </tr>
              </table>
            </td>
          </tr>
''' + footer('#665f55', accent) + WRAP_CLOSE

# --------------------------------------------------------------------------- 4. calendario
def month_table(year, month, blue, red, ink, muted):
    cal = calendar.Calendar(firstweekday=0)
    names = ['L', 'M', 'M', 'G', 'V', 'S', 'D']
    title = ['', 'gennaio', 'febbraio', 'marzo', 'aprile', 'maggio', 'giugno', 'luglio', 'agosto', 'settembre', 'ottobre', 'novembre', 'dicembre'][month]
    rows = ''.join(f'<td align="center" class="t-muted" style="padding:4px 0;font-family:{SANS};font-size:11px;line-height:14px;font-weight:bold;color:{muted};">{n}</td>' for n in names)
    out = [f'<tr>{rows}</tr>']
    for week in cal.monthdatescalendar(year, month):
        cells = ''
        for d in week:
            if d.month != month:
                cells += '<td style="padding:1px;">&nbsp;</td>'
                continue
            closed = CLOSE_FROM <= d <= CLOSE_TO
            reopen = d == REOPEN
            if closed:
                style, cls = f'background-color:{red};color:#ffffff;font-weight:bold;', ''
            elif reopen:
                style, cls = f'background-color:{blue};color:#ffffff;font-weight:bold;', ''
            else:
                style, cls = f'color:{ink};', ' class="t-strong"'
            cells += f'<td align="center" style="padding:1px;"><div{cls} style="width:28px;height:28px;line-height:28px;border-radius:14px;margin:0 auto;font-family:{SANS};font-size:13px;{style}">{d.day}</div></td>'
        out.append(f'<tr>{cells}</tr>')
    return f'''<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
  <tr><td class="t-strong" style="padding:0 0 8px 4px;font-family:{SANS};font-size:15px;line-height:20px;font-weight:bold;color:{ink};">{title.capitalize()} {year}</td></tr>
  <tr><td><table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">{''.join(out)}</table></td></tr>
</table>'''

def calendario():
    blue, red, ink, body, muted = '#0071b0', '#c22735', '#0f2537', '#334155', '#5b6b7b'
    css = dark_css('#0f1b26', '#16263a', '#1d3249', '#f1f5f9', '#cbd5e1', '#94a3b8', '#7cc4f0')
    legend = lambda color, text: f'<td valign="middle" style="padding-right:6px;"><div style="width:12px;height:12px;border-radius:6px;background-color:{color};font-size:0;line-height:0;">&nbsp;</div></td><td valign="middle" class="t-muted" style="padding-right:18px;font-family:{SANS};font-size:13px;line-height:18px;color:{muted};">{text}</td>'
    row = lambda ic, title, text: f'''<tr>
  <td valign="top" width="40" style="padding:0 14px 18px 0;">{icon(ic, 28)}</td>
  <td valign="top" style="padding:0 0 18px 0;font-family:{SANS};">
    <p class="t-strong" style="margin:0;font-size:15px;line-height:22px;font-weight:bold;color:{ink};">{title}</p>
    <p class="t-body" style="margin:2px 0 0 0;font-size:15px;line-height:22px;color:{body};">{text}</p>
  </td>
</tr>'''
    return head('Chiusura per le feste — Sottana Service', css) + wrap_open('#eef3f8') + f'''          <tr>
            <td class="bg-card" style="background-color:#ffffff;border-radius:16px;border-top:6px solid {red};">
              <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                <tr>
                  <td class="px" style="padding:32px 44px 4px 44px;font-family:{SANS};">
                    <table role="presentation" cellpadding="0" cellspacing="0" border="0"><tr>
                      <td valign="middle" style="padding-right:10px;">{icon('snowflake-blue', 22)}</td>
                      <td valign="middle" class="t-link" style="font-size:12px;line-height:16px;font-weight:bold;letter-spacing:3px;text-transform:uppercase;color:{blue};">Avviso · Feste 2026</td>
                    </tr></table>
                    <h1 class="h1 t-strong" style="margin:12px 0 0 0;font-size:32px;line-height:40px;font-weight:800;color:{ink};">Chiusi dal 24 dicembre al 6 gennaio</h1>
                    <p class="t-body" style="margin:10px 0 0 0;font-size:17px;line-height:26px;color:{body};">Riapriamo <strong class="t-strong" style="color:{ink};">giovedì 7 gennaio 2027</strong>. Buone feste!</p>
                  </td>
                </tr>
                <tr>
                  <td class="px" style="padding:24px 44px 6px 44px;">
                    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" class="bg-soft" style="background-color:#f6f9fc;border:1px solid #e2ebf3;border-radius:14px;">
                      <tr>
                        <td class="cal-pad" style="padding:20px 14px 8px 14px;">
                          <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0"><tr>
                            <td class="stack" width="50%" valign="top" style="padding-right:8px;">{month_table(2026, 12, blue, red, ink, muted)}</td>
                            <td class="stack" width="50%" valign="top" style="padding-left:8px;">{month_table(2027, 1, blue, red, ink, muted)}</td>
                          </tr></table>
                        </td>
                      </tr>
                      <tr>
                        <td style="padding:4px 20px 18px 20px;">
                          <table role="presentation" cellpadding="0" cellspacing="0" border="0"><tr>{legend(red, 'studio chiuso')}{legend(blue, 'riapertura')}</tr></table>
                        </td>
                      </tr>
                    </table>
                  </td>
                </tr>
                {body_slot(body, pad='22px 44px 6px 44px')}
                <tr>
                  <td class="px" style="padding:22px 44px 6px 44px;">
                    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                      {row('phone-blue', 'Fino a mercoledì 23 dicembre', 'Ci trovi al <a href="tel:+39041455552" class="t-link" style="color:' + blue + ';text-decoration:none;font-weight:bold;">041 455552</a> negli orari di sempre.')}
                      {row('mail-blue', 'Durante la chiusura', 'Scrivici a <a href="mailto:studio@sottana.com" class="t-link" style="color:' + blue + ';text-decoration:none;font-weight:bold;">studio@sottana.com</a>: leggeremo tutto e ti risponderemo al rientro.')}
                      {row('check-blue', 'Controlli in scadenza a inizio anno?', 'Scrivici: li mettiamo in calendario con te dalla riapertura.')}
                    </table>
                  </td>
                </tr>
                <tr><td class="px" align="center" style="padding:10px 44px 36px 44px;">{button('Scrivici una email', 'mailto:studio@sottana.com', blue)}</td></tr>
              </table>
            </td>
          </tr>
''' + footer('#55657a', blue) + WRAP_CLOSE

# --------------------------------------------------------------------------- 5. essenziale
def essenziale():
    blue, ink, body, muted, line = '#0071b0', '#111827', '#374151', '#6b7280', '#e5e7eb'
    css = dark_css('#0b0f14', '#111827', '#1f2937', '#f9fafb', '#d1d5db', '#9ca3af', '#7cc4f0')
    item = lambda ic, k, v: f'''<tr>
  <td width="40" valign="top" style="padding:18px 14px 16px 0;border-top:1px solid {line};">{icon(ic, 24)}</td>
  <td valign="top" style="padding:16px 0;border-top:1px solid {line};font-family:{SANS};">
    <p class="t-muted" style="margin:0;font-size:12px;line-height:18px;letter-spacing:1px;text-transform:uppercase;color:{muted};">{k}</p>
    <p class="t-strong" style="margin:2px 0 0 0;font-size:16px;line-height:24px;color:{ink};">{v}</p>
  </td>
</tr>'''
    return head('Buone feste — Sottana Service', css) + wrap_open('#f4f5f7') + f'''          <tr>
            <td class="bg-card" style="background-color:#ffffff;border-radius:12px;">
              <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                <tr>
                  <td class="px" style="padding:44px 52px 0 52px;">
                    {icon('snowflake-blue', 40, 'Un fiocco di neve stilizzato')}
                    <h1 class="h1 t-strong" style="margin:22px 0 0 0;font-family:{SANS};font-size:36px;line-height:42px;font-weight:800;letter-spacing:-0.5px;color:{ink};">Buone feste.</h1>
                    <p class="t-muted" style="margin:8px 0 0 0;font-family:{SANS};font-size:16px;line-height:24px;color:{muted};">Da Sottana Service, con un grazie sincero per quest'anno insieme.</p>
                  </td>
                </tr>
                {body_slot(body, pad='26px 52px 6px 52px')}
                <tr>
                  <td class="px" style="padding:26px 52px 6px 52px;">
                    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                      {item('calendar-blue', 'Chiusura', '24 dicembre 2026 &ndash; 6 gennaio 2027')}
                      {item('clock-blue', 'Riapertura', 'Giovedì 7 gennaio 2027')}
                      {item('mail-blue', 'Nel frattempo', '<a href="mailto:studio@sottana.com" class="t-link" style="color:' + blue + ';text-decoration:none;font-weight:bold;">studio@sottana.com</a><br><span class="t-muted" style="font-size:14px;color:' + muted + ';">rispondiamo al rientro</span>')}
                      {item('phone-blue', 'Fino al 23/12', '<a href="tel:+39041455552" class="t-link" style="color:' + blue + ';text-decoration:none;font-weight:bold;">041 455552</a>')}
                    </table>
                  </td>
                </tr>
                <tr>
                  <td class="px" style="padding:22px 52px 44px 52px;font-family:{SANS};">
                    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="border-top:1px solid {line};"><tr>
                      <td class="t-strong" style="padding-top:22px;font-size:15px;line-height:22px;font-weight:bold;color:{ink};">Marco Sottana</td>
                      <td align="right" style="padding-top:18px;">{button('Scrivici', 'mailto:studio@sottana.com', blue, radius='8px', width=140)}</td>
                    </tr></table>
                  </td>
                </tr>
              </table>
            </td>
          </tr>
''' + footer('#5a616d', blue) + WRAP_CLOSE

# --------------------------------------------------------------------------- componenti v6/v7
# v6 e v7 migliorano il v1 (ADR 0008, «migliorare, non riusare»): scena ridisegnata, timeline della chiusura,
# link «segna le date», mailto precompilati, contenuto legato al lavoro dello studio, invito a rispondere.
from urllib.parse import quote

def mailto(subject, body):
    return f'mailto:studio@sottana.com?subject={quote(subject)}&amp;body={quote(body)}'

GCAL = ('https://calendar.google.com/calendar/render?action=TEMPLATE&amp;text=' + quote('Sottana Service chiuso per le feste')
        + '&amp;dates=20261224/20270107&amp;details=' + quote('Riapriamo giovedì 7 gennaio 2027. studio@sottana.com - 041 455552')
        + '&amp;location=' + quote('Mogliano Veneto (TV)'))
OUTLOOK = ('https://outlook.live.com/calendar/0/action/compose?subject=' + quote('Sottana Service chiuso per le feste')
           + '&amp;startdt=2026-12-24&amp;enddt=2027-01-07&amp;allday=true&amp;body=' + quote('Riapriamo giovedì 7 gennaio 2027. studio@sottana.com - 041 455552'))
ICS = ASSET + '/chiusura-feste-2026.ics'

V_BLUE, V_INK, V_BODY, V_MUTED, V_RED, V_GREEN = '#0071b0', '#0f2537', '#334155', '#55657a', '#c22735', '#1f7a50'
V_CSS = dark_css('#0f1b26', '#16263a', '#1d3249', '#f1f5f9', '#cbd5e1', '#94a3b8', '#7cc4f0',
                 '    .t-red { color:#ff8a93 !important; }\n    .t-green { color:#6fd3a0 !important; }\n    .bg-icon { background-color:#24405c !important; }\n    .bg-pill { background-color:#24405c !important; color:#f1f5f9 !important; }\n')

def v_header(right):
    return f'''          <tr>
            <td class="px" style="padding:0 8px 16px 8px;">
              <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0"><tr>
                <td align="left"><a href="https://sottana.com" style="text-decoration:none;"><span style="display:inline-block;background-color:{V_BLUE};color:#ffffff;font-family:{SANS};font-size:15px;font-weight:bold;letter-spacing:2px;padding:8px 14px;border-radius:6px;">SOTTANA</span></a></td>
                <td align="right" class="t-muted" style="font-family:{SANS};font-size:13px;color:{V_MUTED};">{right}</td>
              </tr></table>
            </td>
          </tr>
'''

def v_hero(gif, alt):
    return f'''<tr>
  <td style="background-color:#0c3a63;border-radius:16px 16px 0 0;line-height:0;font-size:0;">
    <img src="{ASSET}/{gif}" width="600" height="320" alt="{alt}" style="display:block;width:100%;max-width:600px;height:auto;border-radius:16px 16px 0 0;background-color:#0c3a63;color:#ffffff;font-family:{SANS};font-size:16px;line-height:22px;">
  </td>
</tr>'''

def v_title(eyebrow, title, lead):
    return f'''<tr>
  <td class="px" style="padding:32px 48px 0 48px;font-family:{SANS};">
    <p class="t-red" style="margin:0 0 8px 0;font-size:13px;line-height:18px;font-weight:bold;letter-spacing:3px;text-transform:uppercase;color:{V_RED};">{eyebrow}</p>
    <h1 class="h1 t-strong" style="margin:0;font-size:30px;line-height:38px;font-weight:800;color:{V_INK};">{title}</h1>
    <p class="t-body" style="margin:12px 0 0 0;font-size:17px;line-height:26px;color:{V_BODY};">{lead}</p>
  </td>
</tr>'''

def v_section_title(kicker, title, pad='34px 48px 6px 48px'):
    return f'''<tr>
  <td class="px" style="padding:{pad};font-family:{SANS};">
    <p class="t-link" style="margin:0;font-size:12px;line-height:16px;font-weight:bold;letter-spacing:2px;text-transform:uppercase;color:{V_BLUE};">{kicker}</p>
    <h2 class="t-strong" style="margin:4px 0 0 0;font-size:21px;line-height:28px;font-weight:800;color:{V_INK};">{title}</h2>
  </td>
</tr>'''

def v_timeline():
    def cell(bar, when, title, sub, cls):
        return f'''<td class="stack" width="33%" valign="top" style="padding:0 5px;">
  <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
    <tr><td style="height:6px;background-color:{bar};border-radius:3px;font-size:0;line-height:0;">&nbsp;</td></tr>
    <tr><td style="padding:10px 2px 4px 2px;font-family:{SANS};">
      <p class="t-muted" style="margin:0;font-size:12px;line-height:16px;color:{V_MUTED};">{when}</p>
      <p class="{cls}" style="margin:2px 0 0 0;font-size:16px;line-height:22px;font-weight:800;color:{bar};">{title}</p>
      <p class="t-body" style="margin:2px 0 0 0;font-size:14px;line-height:20px;color:{V_BODY};">{sub}</p>
    </td></tr>
  </table>
</td>'''
    tel = f'<a href="tel:+39041455552" class="t-link" style="color:{V_BLUE};text-decoration:none;font-weight:bold;">041 455552</a>'
    return f'''<tr>
  <td class="px" style="padding:22px 43px 4px 43px;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0"><tr>
      {cell(V_GREEN, 'fino a mercoledì 23 dicembre', 'Aperti', 'ci trovi al ' + tel, 't-green')}
      {cell(V_RED, 'da giovedì 24 dicembre<br>a mercoledì 6 gennaio', 'Studio chiuso', 'scrivici: leggiamo tutto al rientro', 't-red')}
      {cell(V_BLUE, 'da giovedì 7 gennaio 2027', 'Di nuovo in studio', 'si riparte con i controlli', 't-link')}
    </tr></table>
  </td>
</tr>'''

def v_calendar_links():
    a = lambda href, label: f'<a href="{href}" class="t-link" style="color:{V_BLUE};text-decoration:underline;font-weight:bold;">{label}</a>'
    return f'''<tr>
  <td class="px" style="padding:12px 48px 0 48px;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" class="bg-soft" style="background-color:#f2f8fc;border:1px solid #cfe3f1;border-radius:12px;"><tr>
      <td width="44" valign="middle" style="padding:12px 0 12px 14px;">{icon('calendar-check', 28)}</td>
      <td valign="middle" class="t-body" style="padding:12px 14px;font-family:{SANS};font-size:14px;line-height:21px;color:{V_BODY};">
        <strong class="t-strong" style="color:{V_INK};">Segna le date nel tuo calendario:</strong><br>
        {a(GCAL, 'Google')} &nbsp;·&nbsp; {a(OUTLOOK, 'Outlook')} &nbsp;·&nbsp; {a(ICS, 'Apple e altri (.ics)')}
      </td>
    </tr></table>
  </td>
</tr>'''

def v_signature(text):
    return f'''<tr>
  <td class="px" style="padding:30px 48px 34px 48px;font-family:{SANS};">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="border-top:1px solid #e2e8f0;"><tr>
      <td class="t-body" style="padding-top:22px;font-size:15px;line-height:23px;color:{V_BODY};">
        {text}<br><br>
        <span class="t-strong" style="font-weight:bold;color:{V_INK};">Marco Sottana</span><br>
        <span class="t-muted" style="font-size:13px;color:{V_MUTED};">Sottana Service · radioprotezione e sicurezza degli elettromedicali</span>
      </td>
    </tr></table>
  </td>
</tr>'''

def v_page(title, right, rows):
    return head(title, V_CSS) + wrap_open('#eef3f8') + v_header(right) + f'''          <tr>
            <td class="bg-card" style="background-color:#ffffff;border-radius:16px;">
              <div role="article" aria-roledescription="email" lang="it">
              <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
{rows}
              </table>
              </div>
            </td>
          </tr>
''' + footer('#55657a', V_BLUE) + WRAP_CLOSE

# --------------------------------------------------------------------------- 6. mascotte: chiusura
def mascotte_chiusura():
    def item(ic, title, text):
        return f'''<tr>
  <td width="52" valign="top" style="padding:0 14px 18px 0;">
    <table role="presentation" cellpadding="0" cellspacing="0" border="0"><tr><td class="bg-icon" style="background-color:#eaf4fb;border-radius:12px;padding:8px;">{icon(ic, 28)}</td></tr></table>
  </td>
  <td valign="top" style="padding:2px 0 18px 0;font-family:{SANS};">
    <p class="t-strong" style="margin:0;font-size:16px;line-height:22px;font-weight:bold;color:{V_INK};">{title}</p>
    <p class="t-body" style="margin:3px 0 0 0;font-size:15px;line-height:22px;color:{V_BODY};">{text}</p>
  </td>
</tr>'''
    booking = mailto('Controlli di inizio 2027',
                     'Buongiorno,\n\nvorrei programmare i controlli in scadenza a inizio 2027 (RX / elettromedicali).\n\nStudio:\nTelefono:\nPeriodo preferito:\n\nGrazie')
    rows = '\n'.join([
        v_hero('elephant-santa-chiusura.gif', "L'elefantino di Sottana Service, con cappello da Babbo Natale e sciarpa, gira la chiave nella porta dello studio. Sul cartello: chiuso fino al 6 gennaio."),
        v_title('Buone feste', 'Chiudiamo lo studio, non la nostra attenzione', "Due settimane di pausa per ricaricarci. Prima di andare, l'elefantino ha preparato una piccola checklist per il tuo studio."),
        body_slot(V_BODY, pad='18px 48px 0 48px'),
        v_section_title('Le date', 'Quando siamo chiusi'),
        v_timeline(),
        v_calendar_links(),
        v_section_title('Prima di chiudere anche tu', "La checklist dell'elefantino"),
        f'''<tr>
  <td class="px" style="padding:14px 48px 0 48px;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
      {item('power', 'Spegni gli apparecchi radiologici', "RX endorale, OPT e CBCT spenti dall'interruttore generale: niente accensioni accidentali durante la chiusura.")}
      {item('apron', 'Appendi camici e collari piombati', 'Appesi o stesi, mai piegati: le pieghe crepano lo strato protettivo.')}
      {item('dosimeter', 'Riponi i dosimetri al loro posto', 'Lontano dagli apparecchi e dalle fonti di calore, così misurano solo la dose del lavoro.')}
      {item('calendar-check', 'Dai uno sguardo allo scadenzario', 'Verifiche RX o elettromedicali in scadenza a gennaio o febbraio? Scrivici ora: le mettiamo in agenda dalla riapertura.')}
    </table>
  </td>
</tr>''',
        f'<tr><td class="px" align="center" style="padding:10px 48px 8px 48px;">{button("Prenota i controlli di gennaio", booking, V_BLUE, width=300)}</td></tr>',
        f'<tr><td class="px t-muted" align="center" style="padding:4px 48px 0 48px;font-family:{SANS};font-size:14px;line-height:20px;color:{V_MUTED};">Si apre una email già scritta per te: basta completarla. O{PHONE_LINE.format(c=V_BLUE)[1:]}.</td></tr>',
        v_signature("Grazie per la fiducia di quest'anno: per noi il lavoro più bello è un tuo studio sicuro e in regola.<br>Buone feste a te, al tuo staff e ai tuoi pazienti."),
    ])
    return v_page('Chiudiamo per le feste — Sottana Service', 'Chiusura feste 2026', rows)

# --------------------------------------------------------------------------- 7. mascotte: raggi X e quiz
QUIZ = [
    ('In che giorno Wilhelm Röntgen fece la prima radiografia della storia, la mano della moglie?',
     ['14 febbraio 1895', '22 dicembre 1895', '1° aprile 1896'], 'B',
     "22 dicembre 1895: la radiografia più famosa di sempre è nata a tre giorni da Natale. Röntgen presentò la scoperta il 28 dicembre."),
    ('Una radiografia endorale dà una dose paragonabile a…',
     ['circa un giorno di radioattività naturale', 'circa un mese', 'circa un anno'], 'A',
     "Circa 0,005 mSv, più o meno quanto riceviamo in un giorno dall'ambiente. Bassa sì, ma sempre giustificata e ottimizzata: per questo esistono i controlli di qualità."),
    ('Come «sentono» gli elefanti i richiami di altri elefanti lontani chilometri?',
     ['con le zanne', 'alzando la proboscide come un\'antenna', 'anche con le zampe, dalle vibrazioni del terreno'], 'C',
     'Con le zampe captano le vibrazioni a bassa frequenza che viaggiano nel terreno. Il nostro elefantino, per fortuna, legge anche le email.'),
]

def mascotte_raggi_x():
    def question(n, q, options):
        opts = ''.join(f'''<tr>
  <td width="34" valign="top" style="padding:6px 0;"><div class="bg-pill" style="width:26px;height:26px;line-height:26px;border-radius:13px;background-color:#eaf4fb;color:{V_BLUE};font-family:{SANS};font-size:13px;font-weight:bold;text-align:center;">{'ABC'[i]}</div></td>
  <td valign="top" class="t-body" style="padding:9px 0 6px 0;font-family:{SANS};font-size:15px;line-height:20px;color:{V_BODY};">{o}</td>
</tr>''' for i, o in enumerate(options))
        return f'''<tr>
  <td class="px" style="padding:12px 48px 4px 48px;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" class="bg-soft" style="background-color:#f7fafc;border:1px solid #e2ebf3;border-radius:14px;">
      <tr><td style="padding:18px 20px 12px 20px;font-family:{SANS};">
        <p class="t-link" style="margin:0;font-size:12px;line-height:16px;font-weight:bold;letter-spacing:2px;text-transform:uppercase;color:{V_BLUE};">Domanda {n} di 3</p>
        <p class="t-strong" style="margin:4px 0 8px 0;font-size:17px;line-height:24px;font-weight:bold;color:{V_INK};">{q}</p>
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">{opts}</table>
      </td></tr>
    </table>
  </td>
</tr>'''
    answers = ''.join(f'''<tr>
  <td width="34" valign="top" style="padding:4px 0 12px 0;"><div style="width:26px;height:26px;line-height:26px;border-radius:13px;background-color:{V_GREEN};color:#ffffff;font-family:{SANS};font-size:13px;font-weight:bold;text-align:center;">{a}</div></td>
  <td valign="top" class="t-body" style="padding:6px 0 12px 0;font-family:{SANS};font-size:14px;line-height:21px;color:{V_BODY};"><strong class="t-strong" style="color:{V_INK};">{n}.</strong> {why}</td>
</tr>''' for n, (_, _, a, why) in enumerate(QUIZ, 1))
    score = mailto('Quiz di Natale: ho fatto __/3', 'Ciao elefantino,\n\nal quiz delle feste ho fatto __ su 3.\n\nBuone feste!')
    rows = '\n'.join([
        v_hero('elephant-santa-raggi-x.gif', "L'elefantino di Sottana Service, con cappello da Babbo Natale, camice piombato e dosimetro, indica un negatoscopio: la radiografia del regalo mostra un osso e un dente. Nel fumetto: Tutto in regola!"),
        v_title('Buone feste', 'Abbiamo controllato anche i regali: tutto in regola!', "Quest'anno ti salutiamo con un sorriso e tre domande. Ci vogliono trenta secondi, e le risposte sono in fondo."),
        body_slot(V_BODY, pad='18px 48px 0 48px'),
        v_section_title('Il quiz delle feste', '3 domande, 30 secondi', pad='30px 48px 2px 48px'),
        *[question(n, q, o) for n, (q, o, _, _) in enumerate(QUIZ, 1)],
        f'<tr><td class="px" align="center" style="padding:18px 48px 6px 48px;">{button("Rispondi con il tuo punteggio", score, V_BLUE, width=300)}</td></tr>',
        f'<tr><td class="px t-muted" align="center" style="padding:2px 48px 0 48px;font-family:{SANS};font-size:14px;line-height:20px;color:{V_MUTED};">Ci fa piacere leggerti: rispondiamo a tutti dal 7 gennaio.</td></tr>',
        v_section_title('Le date', 'Lo studio va in pausa'),
        v_timeline(),
        v_calendar_links(),
        v_signature("Grazie per la fiducia di quest'anno: per noi il regalo più bello è un tuo studio sicuro e in regola.<br>Buone feste a te, al tuo staff e ai tuoi pazienti."),
        f'''<tr>
  <td class="px" style="padding:0 48px 36px 48px;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" class="bg-soft" style="background-color:#f2faf5;border:1px solid #cfe9db;border-radius:14px;">
      <tr><td style="padding:18px 20px 6px 20px;">
        <table role="presentation" cellpadding="0" cellspacing="0" border="0"><tr>
          <td valign="middle" style="padding-right:10px;">{icon('bulb', 28)}</td>
          <td valign="middle" class="t-strong" style="font-family:{SANS};font-size:17px;line-height:24px;font-weight:800;color:{V_INK};">Le soluzioni</td>
        </tr></table>
      </td></tr>
      <tr><td style="padding:8px 20px 8px 20px;"><table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">{answers}</table></td></tr>
    </table>
  </td>
</tr>''',
    ])
    return v_page('Il quiz delle feste — Sottana Service', 'Buone feste 2026', rows)


# importabile: gen_ferie.py riusa gli helper senza rigenerare questi sette file
if __name__ == '__main__':
  for name, fn in [('natale-2026-1-mascotte', mascotte), ('natale-2026-2-biglietto', biglietto), ('natale-2026-3-lettera', lettera),
                 ('natale-2026-4-calendario', calendario), ('natale-2026-5-essenziale', essenziale),
                 ('natale-2026-6-mascotte-chiusura', mascotte_chiusura), ('natale-2026-7-mascotte-raggi-x', mascotte_raggi_x)]:
    (OUT / f'{name}.html').write_text(fn())
    print(name, len(fn()))
