# Branding de VoluntaRed (Hito 1: solo colores)

## Paleta de colores

| Rol | Nombre | HEX | Dónde se usa |
|---|---|---|---|
| Primario | Verde esperanza | `#1B6B5A` | Encabezado y menú, botones, encabezados de tablas, enlaces |
| Secundario | Azul petróleo | `#264653` | Pie de página, títulos, botón al pasar el mouse |
| Acento | Naranja cálido | `#E9A23B` | Opción activa del menú, botón destacado, borde de las tarjetas |
| Fondo | Gris verdoso claro | `#F4F7F6` | Fondo de todas las páginas |
| Texto | Gris oscuro | `#1F2933` | Texto principal |

Colores de apoyo: blanco `#FFFFFF` (tarjetas y tablas), borde `#D5DEDB`, error `#B3261E` y éxito `#1E6B3A`.

**Idea del color:** el verde representa el voluntariado y el medio ambiente (campañas de limpieza y reforestación en Huánuco); el naranja recuerda la energía y el calor de ayudar a los demás.

## Cómo está aplicada

Todos los colores están definidos **una sola vez** como variables CSS en `public/css/app.css` (bloque `:root`, por ejemplo `--color-primario`). Las vistas Blade no tienen ningún color escrito: solo usan clases del archivo CSS. Si se quiere cambiar un color, se cambia en un solo lugar.

Aplicada en: menú y encabezado, botones, enlaces, títulos, tarjetas, tablas, formularios, mensajes de error/éxito y pie de página (ver capturas en `docs/evidencias/`).

## Verificación de legibilidad (contraste)

Se calculó la relación de contraste según WCAG 2.1. El mínimo recomendado para texto normal es 4.5:1.

| Uso | Colores (texto sobre fondo) | Contraste | Resultado |
|---|---|---|---|
| Texto blanco sobre primario (menú, botones, tablas) | `#FFFFFF` sobre `#1B6B5A` | 6.37:1 | Cumple (mínimo 4.5:1) |
| Texto blanco sobre secundario (pie de página) | `#FFFFFF` sobre `#264653` | 10.08:1 | Cumple (mínimo 4.5:1) |
| Texto oscuro sobre acento (enlace activo, botón destacado) | `#1F2933` sobre `#E9A23B` | 6.81:1 | Cumple (mínimo 4.5:1) |
| Texto principal sobre fondo | `#1F2933` sobre `#F4F7F6` | 13.69:1 | Cumple (mínimo 4.5:1) |
| Enlaces (primario) sobre fondo | `#1B6B5A` sobre `#F4F7F6` | 5.91:1 | Cumple (mínimo 4.5:1) |
| Títulos (secundario) sobre blanco | `#264653` sobre `#FFFFFF` | 10.08:1 | Cumple (mínimo 4.5:1) |
| Mensajes de error sobre blanco | `#B3261E` sobre `#FFFFFF` | 6.54:1 | Cumple (mínimo 4.5:1) |
| Mensajes de éxito sobre blanco | `#1E6B3A` sobre `#FFFFFF` | 6.52:1 | Cumple (mínimo 4.5:1) |

Todas las combinaciones cumplen, por lo que el texto es legible sobre cada color de fondo.
