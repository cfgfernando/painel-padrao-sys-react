---
name: Civic Performance Framework
colors:
  surface: '#f7f9fb'
  surface-dim: '#d8dadc'
  surface-bright: '#f7f9fb'
  surface-container-lowest: '#ffffff'
  surface-container-low: '#f2f4f6'
  surface-container: '#eceef0'
  surface-container-high: '#e6e8ea'
  surface-container-highest: '#e0e3e5'
  on-surface: '#191c1e'
  on-surface-variant: '#45464d'
  inverse-surface: '#2d3133'
  inverse-on-surface: '#eff1f3'
  outline: '#76777d'
  outline-variant: '#c6c6cd'
  surface-tint: '#565e74'
  primary: '#000000'
  on-primary: '#ffffff'
  primary-container: '#131b2e'
  on-primary-container: '#7c839b'
  inverse-primary: '#bec6e0'
  secondary: '#0051d5'
  on-secondary: '#ffffff'
  secondary-container: '#316bf3'
  on-secondary-container: '#fefcff'
  tertiary: '#000000'
  on-tertiary: '#ffffff'
  tertiary-container: '#271901'
  on-tertiary-container: '#98805d'
  error: '#ba1a1a'
  on-error: '#ffffff'
  error-container: '#ffdad6'
  on-error-container: '#93000a'
  primary-fixed: '#dae2fd'
  primary-fixed-dim: '#bec6e0'
  on-primary-fixed: '#131b2e'
  on-primary-fixed-variant: '#3f465c'
  secondary-fixed: '#dbe1ff'
  secondary-fixed-dim: '#b4c5ff'
  on-secondary-fixed: '#00174b'
  on-secondary-fixed-variant: '#003ea8'
  tertiary-fixed: '#fcdeb5'
  tertiary-fixed-dim: '#dec29a'
  on-tertiary-fixed: '#271901'
  on-tertiary-fixed-variant: '#574425'
  background: '#f7f9fb'
  on-background: '#191c1e'
  surface-variant: '#e0e3e5'
  surface-card: '#FFFFFF'
  border-subtle: '#E2E8F0'
  status-success: '#10B981'
  status-warning: '#F59E0B'
  status-critical: '#F43F5E'
  nav-text-inactive: '#94A3B8'
typography:
  headline-xl:
    fontFamily: Inter
    fontSize: 36px
    fontWeight: '800'
    lineHeight: 40px
    letterSpacing: -0.02em
  headline-lg:
    fontFamily: Inter
    fontSize: 30px
    fontWeight: '700'
    lineHeight: 36px
    letterSpacing: -0.02em
  headline-md:
    fontFamily: Inter
    fontSize: 24px
    fontWeight: '700'
    lineHeight: 32px
    letterSpacing: -0.01em
  body-lg:
    fontFamily: Inter
    fontSize: 18px
    fontWeight: '400'
    lineHeight: 28px
  body-md:
    fontFamily: Inter
    fontSize: 16px
    fontWeight: '400'
    lineHeight: 24px
  body-sm:
    fontFamily: Inter
    fontSize: 14px
    fontWeight: '400'
    lineHeight: 20px
  label-caps:
    fontFamily: Inter
    fontSize: 12px
    fontWeight: '600'
    lineHeight: 16px
    letterSpacing: 0.05em
  data-lg:
    fontFamily: JetBrains Mono
    fontSize: 24px
    fontWeight: '600'
    lineHeight: 32px
  data-md:
    fontFamily: JetBrains Mono
    fontSize: 16px
    fontWeight: '500'
    lineHeight: 24px
  data-sm:
    fontFamily: JetBrains Mono
    fontSize: 13px
    fontWeight: '400'
    lineHeight: 18px
rounded:
  sm: 0.25rem
  DEFAULT: 0.5rem
  md: 0.75rem
  lg: 1rem
  xl: 1.5rem
  full: 9999px
spacing:
  container-max: 1280px
  gap-standard: 1.5rem
  gap-compact: 1rem
  margin-page: 2rem
  sidebar-width: 260px
---

## Brand & Style

The design system is engineered for high-stakes institutional performance management. It balances the authority of a civic institution with the precision of a modern data-driven platform. The aesthetic is **Corporate / Modern** with a strong emphasis on **Minimalism** and **Clarity of Data**.

The experience is designed to evoke a sense of structural reliability, focus, and transparency. By stripping away ornamental distractions and utilizing high-contrast institutional tones, the UI directs the user's attention entirely toward actionable metrics and performance indicators. 

The style utilizes:
- **High-contrast navigation** to define the structural hierarchy.
- **Clean Bento-style layouts** to organize disparate data points into a cohesive story.
- **Functional typography** that separates human-readable interface elements from technical performance data.

## Colors

The palette is anchored by **Navy Escuro** (`#0F172A`), providing a "command center" feel to the primary navigation and high-emphasis actions. This is contrasted against a **Slate-50** background to reduce eye strain while maintaining a crisp, clinical environment.

- **Primary:** Used for the sidebar, header backgrounds, and primary CTA buttons. It represents authority and stability.
- **Secondary (Royal Blue):** Reserved for interaction cues, active states, and focus indicators.
- **Surface:** Cards and containers use pure white (`#FFFFFF`) to pop against the slate background.
- **Semantic:** Success, Warning, and Critical colors follow standard industry conventions but are calibrated for high legibility against white surfaces.

## Typography

This design system employs a dual-font strategy to separate intent:
1. **Inter** handles all UI chrome, instructional text, and titles. High-level headers should use `bold` or `extrabold` weights with tight letter-spacing for a modern, impactful look.
2. **JetBrains Mono** is used exclusively for data points. This includes percentages, OKR scores, dates, and currency. The monospaced nature ensures that numbers align perfectly in tables and dashboard cards, facilitating quick scanning.

**Hierarchy Note:** Use `label-caps` for small descriptors above data points to create a "technical datasheet" aesthetic.

## Layout & Spacing

The design system utilizes a **Bento Grid** philosophy. Content is organized into distinct, rectangular tiles of varying sizes that snap to a consistent rhythm.

- **Grid System:** A 12-column fluid grid is used within a maximum container width of `1280px`.
- **Bento Logic:** Dashboard elements should use `gap-6` (24px) for desktop and `gap-4` (16px) for tablet/mobile.
- **Responsiveness:** On mobile, Bento tiles stack vertically. On tablet, tiles may span 6 or 12 columns. On desktop, complex spans (e.g., a 2x2 grid alongside a tall sidebar card) are encouraged to maximize information density without clutter.
- **Margins:** Maintain a consistent `32px` outer margin on desktop to provide visual "breathing room" around the bento structure.

## Elevation & Depth

To maintain a clean and professional appearance, depth is conveyed through **Tonal Layers** and **Low-Contrast Outlines** rather than heavy shadows.

- **Level 0 (Background):** Slate-50 (`#F8FAFC`).
- **Level 1 (Cards/Containers):** White (`#FFFFFF`) with a subtle `1px` border in Slate-200 (`#E2E8F0`).
- **Shadows:** Use a single, discrete shadow (`shadow-sm`) for interactive cards: `0 1px 2px 0 rgba(0, 0, 0, 0.05)`.
- **Interactive Depth:** On hover, a card may transition to a slightly more pronounced shadow or a subtle border color shift to Royal Blue to indicate interactivity.

## Shapes

The shape language is structured and architectural. 
- **Cards & Primary Containers:** Use `rounded-xl` (12px) to soften the density of the data-heavy layout.
- **Buttons & Inputs:** Use `rounded-lg` (8px) for a more precise, functional appearance.
- **Status Chips:** Use fully rounded (pill-shaped) borders to contrast against the rectangular grid system, making status indicators immediately identifiable.

## Components

### Buttons
- **Primary:** Navy Escuro background, white text. Bold, sans-serif.
- **Active/Accent:** Royal Blue background. Used for high-priority specific actions.
- **Ghost:** Transparent background with Slate-200 border for secondary actions.

### SideNavBar
- Fixed to the left. Background `#0F172A`.
- Active items: White text with a 4px Royal Blue vertical bar on the left edge.
- Inactive items: Slate-400 text color.

### Metric Cards (Bento Tiles)
- White background, 12px corner radius.
- Top-aligned label in `label-caps` (Slate-500).
- Centered or bottom-left data point in `data-lg` (Navy).
- Small trend indicator (sparkline or percentage) in semantic colors.

### Tables
- No outer border; horizontal dividers only in Slate-200.
- Header row: Slate-50 background, uppercase labels.
- Data columns: Numbers must use JetBrains Mono and be right-aligned for comparison.

### Chips & Status
- Subtle background (10% opacity of the semantic color).
- Bold text in the 100% semantic color.
- Example: Success chip has `#10B981` text and a light green tint background.