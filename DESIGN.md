# Design Specification: Hybrid News & Campus Portal

This document outlines the design token system, component hierarchy, and layout structure for the hybrid responsive web application. It merges a high-density modern news layout with a corporate institutional footer and utility section.

---

## 1. Color Palette & Typography

### Color Tokens

| Element            | Hex Code  | Usage                                                   |
| :----------------- | :-------- | :------------------------------------------------------ |
| **Primary Dark**   | `#111827` | Main header background, text colors                     |
| **Primary Accent** | `#DC2626` | News badges, live indicators, timestamps                |
| **Footer Blue**    | `#1E40AF` | Global footer background, partner section               |
| **Button Brown**   | `#856443` | Newsletter submit, primary CTAs                         |
| **Card BG**        | `#FFFFFF` | Content grids, carousels (with `#F3F4F6` section fills) |

### Typography Hierarchy

- **Font Family:** Inter / Roboto (Sans-Serif for high readability)
- **Hero Headlines:** `font-bold text-3xl md:text-5xl tracking-tight`
- **Card Titles:** `font-semibold text-lg text-gray-900 line-clamp-2`
- **Metadata/Timestamps:** `text-xs font-medium text-gray-500`

---

## 2. Component Architecture

### A. Navigation & Hero (Upper Layout)

- **Global Navbar:** Sticky layout, dark theme (`#111827`). Contains a structural grid for logo placement, multi-level category navigation, and responsive utility icons (Search/Profile).
- **Split Hero Banner:** \* **Main Stage (70% width):** Aspect-ratio `video` or `16:9` image box with a dark linear gradient overlay (`rgba(0,0,0,0.6)`). Centered absolute-positioned SVG play button with hover scale effects.
    - **Side Feed (30% width):** High-density vertical flex list of minor breaking headlines to maximize above-the-fold engagement.

### B. Content Feed Grid

- **Layout Wrapper:** `.max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-3 gap-8`
- **News Cards:** Flexbox direction column. Images include a `transform hover:scale-105 transition-all` wrapper. Bottom metadata features unified comment and share icons.
- **Sticky Sidebar ("Latest Stories"):** Set `sticky top-20` behavior. Utilizes custom borders (`border-l-2 border-gray-100`) separating text items.

### C. Engagement & Retention (Lower Layout)

- **Newsletter Banner:** Full-width background image block using `bg-cover bg-center` with an overlay opacity layer to ensure high contrast (`text-white`). Form wrapper uses flex inline layout on desktop, stacking on mobile screen widths.
- **Brand Footer:** Solid `#1E40AF` block.
    - **Gallery Grid:** `grid grid-cols-3 gap-2` containing `aspect-square` cropped thumbnails mimicking a live Instagram/Campus media feed.

---

## 3. Responsiveness & Interactivity Matrix

> **Breakpoints Used:** Mobile (`sm: 640px`), Tablet (`md: 768px`), Desktop (`lg: 1024px`, `xl: 1280px`).

- **Grids:** All main sections switch from `grid-cols-1` on mobile to multi-column arrangements on `lg` viewports.
- **Touch Targets:** Interactive elements maintain a minimum size of `44px x 44px` for mobile compliance.
- **Hover States:** Cards elevate via `shadow-lg` and translate vertically (`-translate-y-1`) upon mouse pointer entry.
