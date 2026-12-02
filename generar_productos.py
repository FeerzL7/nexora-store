"""Ilustraciones planas del catálogo de arranque de NEXORA (Unidad 3, Tabla 3).

No son fotos: son siluetas de una sola tinta (negro carbón) con un acento en
rojo NEXORA, sobre fondo transparente. Se escriben como SVG, que el navegador
muestra tal cual, sin dependencias para convertirlas.

Cuando haya fotos reales, guárdalas como image/productos/<id>/principal.jpg (o .webp)
y las vistas extra como 2.jpg, 3.jpg...;
el sitio prefiere la foto y solo usa el dibujo si no la encuentra.
Uso: python generar_productos.py
"""
import math, os

INK = "#1A1A1A"
RED = "#D81B4A"


def svg(cuerpo):
    return (f'<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 400 400" width="800" height="800">'
            f'<g fill="none" stroke="{INK}" stroke-width="10" stroke-linejoin="round" '
            f'stroke-linecap="round">{cuerpo}</g></svg>\n')


PLAYERA = """
<path d="M145 92 L108 108 L82 156 L118 182 L140 158 L140 312 L260 312 L260 158 L282 182 L318 156 L292 108 L255 92
         C246 118 224 130 200 130 C176 130 154 118 145 92 Z" fill="#FFFFFF"/>
<path d="M176 120 C190 128 210 128 224 120" stroke="%s" stroke-width="8"/>
""" % RED

SWEATER = """
<path d="M150 92 L104 112 L72 250 L108 262 L140 172 L140 316 L260 316 L260 172 L292 262 L328 250 L296 112 L250 92
         C240 112 222 122 200 122 C178 122 160 112 150 92 Z" fill="#FFFFFF"/>
<path d="M142 294 L258 294" stroke-width="6"/>
<path d="M78 232 L112 244" stroke-width="6"/><path d="M322 232 L288 244" stroke-width="6"/>
<path d="M140 204 L260 204" stroke="%s" stroke-width="12"/>
""" % RED

TOP = """
<path d="M156 96 L178 96 C182 128 218 128 222 96 L244 96 L250 150 C276 170 284 206 278 254 L122 254
         C116 206 124 170 150 150 Z" fill="#FFFFFF"/>
<path d="M130 228 L270 228" stroke-width="6"/>
<path d="M186 138 L214 138" stroke="%s" stroke-width="8"/>
""" % RED

CHAMARRA_DIANA = """
<path d="M148 94 L104 114 L78 300 L116 306 L140 182 L140 316 L260 316 L260 182 L284 306 L322 300 L296 114 L252 94 Z" fill="#FFFFFF"/>
<path d="M148 94 L176 136 L200 112 L224 136 L252 94" fill="#FFFFFF"/>
<path d="M200 112 L200 316" stroke="%s" stroke-width="8"/>
<path d="M156 248 L182 248"/><path d="M218 248 L244 248"/>
""" % RED

CHAMARRA_MINA = """
<path d="M150 96 L106 116 L82 290 L118 296 L140 186 L140 272 L260 272 L260 186 L282 296 L318 290 L294 116 L250 96 Z" fill="#FFFFFF"/>
<path d="M150 96 L200 162 L250 96" fill="#FFFFFF"/>
<path d="M200 162 L200 272" stroke-width="6"/>
<circle cx="216" cy="194" r="7" fill="%s" stroke="none"/>
<circle cx="216" cy="238" r="7" fill="%s" stroke="none"/>
""" % (RED, RED)

LENTES_OVALADOS = """
<ellipse cx="128" cy="204" rx="58" ry="46" fill="#FFFFFF"/>
<ellipse cx="272" cy="204" rx="58" ry="46" fill="#FFFFFF"/>
<path d="M186 196 C194 184 206 184 214 196"/>
<path d="M70 190 L38 170"/><path d="M330 190 L362 170"/>
<path d="M102 208 L122 190" stroke="%s" stroke-width="8"/>
""" % RED

LENTES_CAT_EYE = """
<path d="M62 166 L184 178 C186 222 162 250 126 250 C92 250 72 224 62 166 Z" fill="#FFFFFF"/>
<path d="M338 166 L216 178 C214 222 238 250 274 250 C308 250 328 224 338 166 Z" fill="#FFFFFF"/>
<path d="M184 188 C194 176 206 176 216 188"/>
<path d="M62 166 L46 146" stroke="%s" stroke-width="12"/><path d="M338 166 L354 146" stroke="%s" stroke-width="12"/>
""" % (RED, RED)

COLLAR_OVALO = """
<path d="M118 100 C118 254 282 254 282 100" stroke-width="6"/>
<circle cx="200" cy="222" r="7" stroke-width="5"/>
<ellipse cx="200" cy="266" rx="26" ry="36" fill="%s" stroke="none"/>
<ellipse cx="200" cy="266" rx="26" ry="36"/>
""" % RED

PULSERA_DIJE = """
<ellipse cx="200" cy="212" rx="118" ry="86" stroke-width="16"/>
<circle cx="200" cy="126" r="20" fill="%s" stroke="none"/>
<circle cx="82" cy="212" r="12" fill="#FFFFFF"/>
<circle cx="318" cy="212" r="12" fill="#FFFFFF"/>
""" % RED

CADENA = """
<path d="M120 96 C110 304 290 304 280 96" stroke-width="8"/>
<path d="M120 96 C110 304 290 304 280 96" stroke="%s" stroke-width="3" stroke-dasharray="3 11"/>
<rect x="268" y="78" width="24" height="16" rx="5" fill="%s" stroke="none"/>
""" % ("#FFFFFF", RED)

ARRACADA = """
<circle cx="142" cy="232" r="62" stroke-width="16"/>
<circle cx="268" cy="232" r="62" stroke-width="16" stroke="%s"/>
<path d="M142 170 C142 130 158 122 172 128"/>
<path d="M268 170 C268 130 284 122 298 128"/>
""" % RED


def perlas():
    cuentas = []
    for i in range(16):
        a = 2 * math.pi * i / 16
        x, y = 200 + 118 * math.cos(a), 212 + 86 * math.sin(a)
        if i % 2:  # esfera dorada (acento)
            cuentas.append(f'<circle cx="{x:.1f}" cy="{y:.1f}" r="11" fill="{RED}" stroke="none"/>')
        else:      # perla
            cuentas.append(f'<circle cx="{x:.1f}" cy="{y:.1f}" r="17" fill="#FFFFFF" stroke-width="7"/>')
    return '\n'.join(cuentas)


# id del producto en catalogo_nexora.sql -> dibujo
PRODUCTOS = {
    1: PLAYERA, 2: SWEATER, 3: TOP, 4: CHAMARRA_DIANA, 5: CHAMARRA_MINA,
    6: LENTES_OVALADOS, 7: LENTES_CAT_EYE,
    8: COLLAR_OVALO, 9: PULSERA_DIJE, 10: CADENA, 11: ARRACADA, 12: perlas(),
}

if __name__ == '__main__':
    raiz = os.path.join(os.path.dirname(os.path.abspath(__file__)), 'image', 'productos')
    for pid, cuerpo in PRODUCTOS.items():
        carpeta = os.path.join(raiz, str(pid))
        os.makedirs(carpeta, exist_ok=True)
        with open(os.path.join(carpeta, 'principal.svg'), 'w', encoding='utf-8') as f:
            f.write(svg(cuerpo))
        print('ok', pid)
