# Entrance motion

Use a .fade-in wrapper around content. Keep button feedback on the control inside it. Add .fade-in-delay-1 through .fade-in-delay-10 for sequences. Each step adds 35 ms up to a maximum of 210 ms. The duration is 300 ms, defined in style.css alongside the easing curve.

assets/js/main.js reveals individual elements once. A container marked data-fade-stagger reveals its children in one frame. Only assets/css/animations.css schedules individual delays. Keep the animation sheet render-blocking to avoid briefly showing content before hiding it.

The hero text band and scroll cue share an opacity entrance. The first slide stays visible while Swiper starts. Font loading uses display=optional to avoid late reflow. Benefits cards fade in without moving or scaling. Other content moves up 4 px. Reduced motion, print and disabled scripting show content immediately. Focused controls appear immediately.

## Integration

Version 1.7.8 includes the responsive benefits layout, inline icons and entrance timing. The dac-gallery plugin supplies the clinic photos, video and comparison lightbox. Keep it enabled. The Trustindex widget and review data remain in WordPress.

## Verification

Check home, about, services, gallery, contact and privacy pages in all languages. Scroll to the bottom, check long groups and keyboard focus, and press each benefits card. Repeat with reduced motion. Check hero wrapping on a cold load.
