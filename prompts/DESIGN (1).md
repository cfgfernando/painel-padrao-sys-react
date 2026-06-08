---
name: Heritage Gold & Matte
colors:
  surface: '#121412'
  surface-dim: '#121412'
  surface-bright: '#383937'
  surface-container-lowest: '#0d0f0d'
  surface-container-low: '#1b1c1a'
  surface-container: '#1f201e'
  surface-container-high: '#292a28'
  surface-container-highest: '#343533'
  on-surface: '#e3e2df'
  on-surface-variant: '#d0c5af'
  inverse-surface: '#e3e2df'
  inverse-on-surface: '#30312e'
  outline: '#99907c'
  outline-variant: '#4d4635'
  surface-tint: '#e9c349'
  primary: '#f2ca50'
  on-primary: '#3c2f00'
  primary-container: '#d4af37'
  on-primary-container: '#554300'
  inverse-primary: '#735c00'
  secondary: '#eac254'
  on-secondary: '#3d2e00'
  secondary-container: '#af8c21'
  on-secondary-container: '#352800'
  tertiary: '#d0cdcd'
  on-tertiary: '#313030'
  tertiary-container: '#b4b2b2'
  on-tertiary-container: '#454544'
  error: '#ffb4ab'
  on-error: '#690005'
  error-container: '#93000a'
  on-error-container: '#ffdad6'
  primary-fixed: '#ffe088'
  primary-fixed-dim: '#e9c349'
  on-primary-fixed: '#241a00'
  on-primary-fixed-variant: '#574500'
  secondary-fixed: '#ffdf90'
  secondary-fixed-dim: '#eac254'
  on-secondary-fixed: '#241a00'
  on-secondary-fixed-variant: '#584400'
  tertiary-fixed: '#e5e2e1'
  tertiary-fixed-dim: '#c8c6c5'
  on-tertiary-fixed: '#1b1b1b'
  on-tertiary-fixed-variant: '#474746'
  background: '#121412'
  on-background: '#e3e2df'
  surface-variant: '#343533'
typography:
  display-lg:
    fontFamily: Libre Caslon Text
    fontSize: 64px
    fontWeight: '700'
    lineHeight: '1.1'
    letterSpacing: -0.02em
  display-lg-mobile:
    fontFamily: Libre Caslon Text
    fontSize: 40px
    fontWeight: '700'
    lineHeight: '1.2'
  headline-md:
    fontFamily: Libre Caslon Text
    fontSize: 32px
    fontWeight: '600'
    lineHeight: '1.3'
  headline-sm:
    fontFamily: Libre Caslon Text
    fontSize: 24px
    fontWeight: '600'
    lineHeight: '1.4'
  body-lg:
    fontFamily: Hanken Grotesk
    fontSize: 18px
    fontWeight: '400'
    lineHeight: '1.6'
  body-md:
    fontFamily: Hanken Grotesk
    fontSize: 16px
    fontWeight: '400'
    lineHeight: '1.6'
  label-caps:
    fontFamily: Hanken Grotesk
    fontSize: 12px
    fontWeight: '700'
    lineHeight: '1.0'
    letterSpacing: 0.1em
rounded:
  sm: 0.125rem
  DEFAULT: 0.25rem
  md: 0.375rem
  lg: 0.5rem
  xl: 0.75rem
  full: 9999px
spacing:
  unit: 8px
  container-max: 1280px
  gutter: 24px
  margin-desktop: 64px
  margin-mobile: 20px
---

## Brand & Style
The design system embodies the "Barbearia Peregrinos" ethos: a sanctuary where traditional craftsmanship meets high-tech precision. The brand personality is authoritative, masculine, and sophisticated, targeting a discerning clientele that values heritage and modern luxury.

The style is a fusion of **Neo-Skeuomorphism and Dark Minimalism**. It utilizes a deep, matte foundation to allow metallic accents to "shimmer" through light play and gradients. The emotional response should be one of exclusivity and "quiet luxury"—the digital equivalent of a high-end leather chair and a glass of aged bourbon.

## Colors
The palette is built on a "Matte Black" (#1C1C1C) canvas, providing a high-contrast backdrop that absorbs light. 

- **Antique Gold (#D4AF37):** Used for primary headings and hero accents. It should often be applied as a subtle metallic gradient rather than a flat fill to simulate a shimmer effect.
- **Rich Gold (#BF9B30):** Reserved for interactive elements (CTAs) and icons to ensure visibility and "clickability" against the dark background.
- **Vintage Cream (#F4F3EF):** Used for body text and secondary card surfaces. This off-white prevents the harshness of pure white (#FFFFFF) and reinforces the "aged paper" luxury aesthetic.

## Typography
The typographic system pairs a classic, editorial Serif with a sharp, technical Sans-serif.

- **Headlines:** Use **Libre Caslon Text**. It carries a literary, historical weight that speaks to the "Peregrinos" (Pilgrims) name. Use tight letter-spacing for large displays to create a premium, "magazine-cover" feel.
- **Body & Technical Info:** Use **Hanken Grotesk**. This font provides the "high-tech modern" balance. Its clean, sharp geometry ensures legibility on dark backgrounds and contrasts beautifully with the ornate headlines.
- **Labels:** Small labels and navigational elements should use Hanken Grotesk in All-Caps with generous letter spacing to evoke luxury branding.

## Layout & Spacing
The layout follows a **Fixed Grid** model for desktop to maintain a controlled, gallery-like presentation, and a fluid model for mobile.

- **Rhythm:** Use an 8px base unit. Wide margins (64px+) on desktop are essential to evoke a sense of "space" and "premium quality."
- **Grid:** A 12-column grid with 24px gutters. Elements should often "float" within larger containers, using asymmetrical placement to mimic editorial design.
- **Mobile:** Breakpoints at 768px (Tablet) and 480px (Mobile). On mobile, gutters reduce to 16px and margins to 20px, with typography scaling down to maintain hierarchy.

## Elevation & Depth
This design system uses **Tonal Layering and Inner Glows** instead of traditional drop shadows to create 3D depth.

- **Surfaces:** The base is #1C1C1C. Elevated cards use a slightly lighter "Off-Black" (#252525).
- **The "Shimmer" Edge:** Elevated elements should feature a 1px top-border or an inner-glow of 10-15% opacity Vintage Cream to simulate light hitting the edge of a physical object.
- **Depth:** Interaction depth is achieved through "pressed" states (slight scale down) and "active" states (increased metallic gradient intensity).
- **Glassmorphism:** Use sparingly for navigation overlays. A 20px backdrop blur with a 10% opacity Vintage Cream tint creates a "frosted obsidian" effect.

## Shapes
Shapes are **Soft (0.25rem)** to maintain a masculine, architectural feel. 

- **Primary Elements:** Buttons and cards use a 4px (0.25rem) radius. This sharp-but-not-stark approach feels modern and precise.
- **Detailing:** Use thin 1px strokes for borders. Avoid large rounded corners, as they detract from the "Vintage Modern" aesthetic. Icons should use "Sharp" or "Minimal Rounding" variants.

## Components
- **Buttons:** Primary CTAs should be "Rich Gold" with a subtle vertical metallic gradient. Use `label-caps` for text. Secondary buttons are "Ghost" style—1px Vintage Cream borders with a hover state that fills with Antique Gold.
- **Cards:** Used for service menus or staff profiles. Cards have a #252525 background with a 1px top-edge highlight. On hover, the 1px border should transition to Antique Gold.
- **Input Fields:** Minimalist. Only a bottom-border in 30% opacity Vintage Cream. When focused, the border becomes Rich Gold with a soft 2px outer glow.
- **Chips/Badges:** Used for "Available" or "Specialty" tags. These should be small, All-Caps, and use the Antique Gold color for text with no background, or a 10% opacity gold fill.
- **The "Signature" Divider:** Use a thin 1px horizontal line that fades out at both ends, with a small Gold icon or logo mark in the center to separate sections.