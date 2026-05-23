---
name: BusKu Design System
colors:
  surface: '#f8f9fb'
  surface-dim: '#d9dadc'
  surface-bright: '#f8f9fb'
  surface-container-lowest: '#ffffff'
  surface-container-low: '#f3f4f6'
  surface-container: '#edeef0'
  surface-container-high: '#e7e8ea'
  surface-container-highest: '#e1e2e4'
  on-surface: '#191c1e'
  on-surface-variant: '#434654'
  inverse-surface: '#2e3132'
  inverse-on-surface: '#f0f1f3'
  outline: '#737685'
  outline-variant: '#c3c6d6'
  surface-tint: '#0c56d0'
  primary: '#003d9b'
  on-primary: '#ffffff'
  primary-container: '#0052cc'
  on-primary-container: '#c4d2ff'
  inverse-primary: '#b2c5ff'
  secondary: '#994700'
  on-secondary: '#ffffff'
  secondary-container: '#fb7800'
  on-secondary-container: '#592600'
  tertiary: '#314368'
  on-tertiary: '#ffffff'
  tertiary-container: '#495a81'
  on-tertiary-container: '#c1d2ff'
  error: '#ba1a1a'
  on-error: '#ffffff'
  error-container: '#ffdad6'
  on-error-container: '#93000a'
  primary-fixed: '#dae2ff'
  primary-fixed-dim: '#b2c5ff'
  on-primary-fixed: '#001848'
  on-primary-fixed-variant: '#0040a2'
  secondary-fixed: '#ffdbc8'
  secondary-fixed-dim: '#ffb68b'
  on-secondary-fixed: '#321200'
  on-secondary-fixed-variant: '#753400'
  tertiary-fixed: '#d8e2ff'
  tertiary-fixed-dim: '#b4c6f3'
  on-tertiary-fixed: '#051a3e'
  on-tertiary-fixed-variant: '#35466c'
  background: '#f8f9fb'
  on-background: '#191c1e'
  surface-variant: '#e1e2e4'
typography:
  display-lg:
    fontFamily: Inter
    fontSize: 48px
    fontWeight: '700'
    lineHeight: '1.2'
    letterSpacing: -0.02em
  headline-lg:
    fontFamily: Inter
    fontSize: 32px
    fontWeight: '700'
    lineHeight: '1.2'
  headline-lg-mobile:
    fontFamily: Inter
    fontSize: 24px
    fontWeight: '700'
    lineHeight: '1.2'
  headline-md:
    fontFamily: Inter
    fontSize: 24px
    fontWeight: '600'
    lineHeight: '1.3'
  headline-sm:
    fontFamily: Inter
    fontSize: 20px
    fontWeight: '600'
    lineHeight: '1.4'
  body-lg:
    fontFamily: Inter
    fontSize: 18px
    fontWeight: '400'
    lineHeight: '1.6'
  body-md:
    fontFamily: Inter
    fontSize: 16px
    fontWeight: '400'
    lineHeight: '1.6'
  body-sm:
    fontFamily: Inter
    fontSize: 14px
    fontWeight: '400'
    lineHeight: '1.5'
  label-md:
    fontFamily: Inter
    fontSize: 14px
    fontWeight: '600'
    lineHeight: '1'
    letterSpacing: 0.05em
  label-sm:
    fontFamily: Inter
    fontSize: 12px
    fontWeight: '500'
    lineHeight: '1'
rounded:
  sm: 0.25rem
  DEFAULT: 0.5rem
  md: 0.75rem
  lg: 1rem
  xl: 1.5rem
  full: 9999px
spacing:
  base: 8px
  xs: 4px
  sm: 12px
  md: 16px
  lg: 24px
  xl: 40px
  container-max: 1200px
  gutter: 24px
  margin-mobile: 16px
---

## Brand & Style
The design system is engineered to convey **reliability, efficiency, and accessibility**. As a travel platform for the Indonesian market, it prioritizes clarity and speed, ensuring users feel a sense of security during the booking process. 

The visual style is **Modern Corporate**, utilizing generous whitespace and a structured grid to reduce cognitive load. It avoids unnecessary ornamentation, focusing instead on high-contrast interaction points and a clear information hierarchy that guides the user from search to payment with minimal friction. The emotional response is one of calm confidence—essential for time-sensitive travel planning.

## Colors
The palette is anchored by **Trust Blue**, a deep, professional hue that reinforces the brand's reliability. This is supported by a functional neutral scale of cool grays and whites to maintain a "clean" feel.

**Vibrant Orange** is reserved exclusively for primary actions (CTAs) and critical status indicators, creating a high-contrast focal point against the blue and white backdrop. This ensures that "Book Now" or "Search" buttons are instantly recognizable even on small, sunlight-glared mobile screens. Success and error states should follow standard semantic conventions (Green/Red) but must be slightly desaturated to align with the professional aesthetic.

## Typography
This design system utilizes **Inter** for its exceptional legibility and neutral, systematic character. The type scale is optimized for high-density information displays, such as bus schedules and seat maps.

- **Headlines:** Use Bold (700) or SemiBold (600) weights to create clear section breaks. 
- **Body Text:** Stick to Regular (400) for long-form content to ensure maximum readability.
- **Micro-copy:** Small labels for "Seat Number" or "Gate" should use Medium (500) or SemiBold (600) at 12px or 14px to maintain legibility despite the small scale.
- **Numerical Data:** Pricing and times should always use Medium or SemiBold weights to stand out within the bus card components.

## Layout & Spacing
The layout follows a **12-column fixed grid** on desktop (max 1200px) and a **4-column fluid grid** on mobile. The spacing rhythm is based on a **4px/8px baseline shift**, ensuring mathematical harmony across all components.

- **Desktop:** Use 24px gutters. Search bars and ticket lists should span the central 8-10 columns for better focus.
- **Mobile:** Horizontal margins are set to 16px. Vertical rhythm should be tighter (16-24px between elements) to keep more information above the fold.
- **Touch Targets:** Ensure all interactive elements have a minimum height of 48px for mobile accessibility.

## Elevation & Depth
Depth is used purposefully to separate the background from interactive layers. This design system avoids heavy drop shadows in favor of **Tonal Layers** and **Soft Ambient Shadows**.

1.  **Level 0 (Base):** Pure White (#FFFFFF) or Light Gray (#F4F5F7) for the main background.
2.  **Level 1 (Cards):** White surfaces with a 1px border (#DFE1E6) or an extremely soft, diffused shadow (0px 4px 12px rgba(0,0,0,0.05)).
3.  **Level 2 (Dropdowns/Modals):** These use a more pronounced shadow (0px 12px 24px rgba(0,0,0,0.15)) to signal temporary focus and high priority.
4.  **Interactions:** Hover states on cards should slightly lift the element (move up 2px) and increase the shadow intensity to provide tactile feedback.

## Shapes
The shape language is **Rounded**, strike a balance between friendly approachability and professional structure. 

- **Primary Buttons & Inputs:** Use a 0.5rem (8px) radius.
- **Ticket Cards & Containers:** Use a 1rem (16px) radius to soften the look of the data-heavy interface.
- **Small Badges (e.g., "AC", "Luxury"):** Use a pill-shaped (full-round) radius to distinguish them from interactive buttons.
- **Iconography:** Icons should feature slightly rounded corners (2px radius on strokes) to align with the UI components.

## Components
Consistent component styling is vital for user trust.

- **Buttons:** 
  - *Primary:* Orange background, white text, no border. 
  - *Secondary:* White background, Blue border, Blue text. 
  - *Ghost:* No background, Blue or Gray text.
- **Input Fields:** 1px border (#DFE1E6), 0.5rem radius. On focus, the border changes to Primary Blue with a 2px outer glow (Blue at 20% opacity).
- **Ticket Cards:** A white container with 1rem radius. Divide the card into three zones: Time/Route (Left), Bus Info (Center), and Price/CTA (Right). Use a dashed vertical line to simulate a physical ticket perforation.
- **Chips/Badges:** Small, low-contrast backgrounds (e.g., Light Blue for "WiFi", Light Green for "Available") with Bold text in the corresponding darker shade.
- **Search Bar:** A prominent elevated component at the top of the landing page, utilizing large icons and 18px body text for origin/destination selection.
- **Seat Map:** Uses 32px x 32px squares with 4px roundedness. Use Color: Gray (Occupied), White with Blue border (Available), and Orange (Selected).