# IntelliSec Brand Guide

## Logo Usage

### Primary Logo
**File**: `/ui/images/intellisec-logo.svg`

```
┌─────────────────────────────────────┐
│    🛡️                               │
│  Shield   Intelli Sec               │
│  (Green)  (White) (Green)          │
│           SECURITY ANALYTICS        │
│           (Gray - All Caps)         │
└─────────────────────────────────────┘
```

### Color Palette

#### Primary Colors
- **Neon Green**: `#00ff88` (Main accent, logo, highlights)
- **Dark Green**: `#00cc6a` (Logo gradient end)
- **Pure Black**: `#000000` (Main background)
- **Dark Gray**: `#161616` (Card backgrounds)

#### Secondary Colors
- **White**: `#ffffff` (Primary text)
- **Light Gray**: `#94a3b8` (Secondary text, subtitles)
- **Slate Gray**: `#64748b` (Tertiary text)
- **Dark Slate**: `#475569` (Footer text)

### Typography

#### Primary Font
- **Font Family**: 'Segoe UI', Arial, sans-serif
- **Logo Text**: 
  - "Intelli": White (#ffffff), Weight: 700
  - "Sec": Green (#00ff88), Weight: 700
  - Size: 20px
- **Tagline**: 
  - "SECURITY ANALYTICS"
  - Color: #94a3b8
  - Size: 8px
  - Letter Spacing: 1px

### Logo Sizes

#### Recommended Sizes
1. **Navigation Header**: 40px height
2. **Login Page**: 50px height  
3. **Sidebar**: 180px width × 45px height
4. **Minimum**: 100px width (maintains legibility)

### Brand Voice

**Tagline**: "Advanced Security Analytics & Fraud Detection Platform"

**Key Messages**:
- Real-time threat detection
- AI-powered analytics
- Comprehensive security monitoring
- Enterprise-grade protection

**Tone**: Professional, confident, cutting-edge, trustworthy

### Visual Elements

#### Shield Icon
- Represents security and protection
- Gradient from bright green to dark green
- Glowing effect for modern tech aesthetic
- Lock symbol inside shield conveys data security

#### Design Style
- **Aesthetic**: Cybersecurity / Matrix-inspired
- **Effects**: Glow, gradients, backdrop blur
- **Animation**: Subtle hover effects, smooth transitions
- **Layout**: Clean, spacious, modern

### Application

#### Where Logo Appears
1. Landing page navigation (top-left)
2. Login page (centered)
3. Dashboard sidebar (top)
4. Browser tab (favicon - future enhancement)

#### Spacing Guidelines
- **Minimum Clear Space**: 10px on all sides
- **Background**: Works on black or very dark backgrounds
- **Never**: Place on light backgrounds without adjustment

### File Formats

**Current**:
- SVG (Scalable Vector Graphics) - Primary format
- Location: `/ui/images/intellisec-logo.svg`

**Future Considerations**:
- PNG versions for social media (1200×630, 400×400)
- Favicon ICO (16×16, 32×32, 64×64)
- Apple Touch Icon (180×180)

## Brand Implementation

### ✅ Completed
- Logo design and creation
- Landing page branding
- Login page branding
- Dashboard logo
- Footer text
- Page titles
- Configuration updates

### 📋 Consistency Checklist
- [ ] All pages show IntelliSec logo
- [ ] No "Tirreno" text visible to users
- [ ] Dark theme with green accents throughout
- [ ] Professional appearance maintained
- [ ] Logo readable at all sizes
- [ ] Brand colors consistent across pages

## Technical Specifications

### SVG Structure
```xml
- ViewBox: 0 0 200 50
- Gradient: Linear, #00ff88 to #00cc6a
- Filter: Gaussian blur glow effect
- Text: Two <text> elements (main + tagline)
- Shield: Custom <path> element
- Lock: <rect> + <path> + <circle> elements
```

### CSS Integration
Logo integrates seamlessly with existing dark theme:
- `background: #000000` (pure black)
- `color: #00ff88` (neon green accents)
- No conflicts with existing styles

### Performance
- File size: ~1KB
- Loads instantly
- No external dependencies
- Scales without pixelation

---

**IntelliSec** - Where security meets intelligence.
