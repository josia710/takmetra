# Takmetra DESIGN.md

Corporate marketing site. Visual base: Bexon HTML Home-06. Copy: TKM-WEB-2026-001 brief.

## Brand tokens

| Token | Hex | Use |
|-------|-----|-----|
| Takmetra Blue | `#38B6FF` | Primary accent, buttons, icons on dark |
| Deep Blue | `#0A6FB8` | Links / blue text on white |
| Black | `#000000` | Hero, dark sections, footer |
| Charcoal | `#191919` | Body text, dark cards |
| Slate | `#5B6670` | Secondary text |
| Cloud | `#F4F6F8` | Light section backgrounds |
| Mist | `#D5DCE3` | Borders |
| White | `#FFFFFF` | Main background |

## Type

- Headings: Poppins 500/700
- Body: Arial, Helvetica, sans-serif · 16px · line-height 1.6
- Buttons: Takmetra Blue background + **black** text (never white on blue)

## Spacing / radius

- 4px grid; section padding generous (Bexon Home-06 rhythm)
- One small radius family from template; do not invent new card systems

## Home-06 keep / hide

| Section | Status |
|---------|--------|
| Header + off-canvas | Keep → Takmetra menu |
| Hero | Keep → brief 3.1 |
| Why Takmetra | Keep → 3.2 |
| Who we are + counters | Keep → 3.3 (no “100+” badge) |
| Services slider | Keep → 4 cards |
| Projects | HIDE |
| Process | Keep → 4 steps |
| Marquee | Keep |
| Awards | REMOVE |
| Testimonials | HIDE |
| Insights | Keep → 3 articles |
| CTA + footer | Keep → brief §2 |

## Bans

- No Next.js / React rewrite
- No Bexon dummy (Bexon, Guy Hawkins, lorem, fake awards)
- No purple/orange template accents
- No shop / login in public nav
- No Phase-2 proof until real content exists

## Stack

HTML pages under `public/site/` + Laravel routes/mail for contact. Template CSS/JS preserved; brand override in `takmetra-brand.css`.
