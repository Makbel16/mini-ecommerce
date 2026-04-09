-- Run in phpMyAdmin if you already have mini_ecommerce and want the expanded catalog
-- without re-importing the full schema. Adjust or remove rows that conflict with your data.
USE mini_ecommerce;

INSERT INTO products (name, price, image, description, stock) VALUES
('Organic Cotton Tee — Navy', 24.99, 'organic-cotton-tee-navy.jpg', 'Soft ringspun cotton, relaxed fit, reinforced collar.', 80),
('Ceramic Coffee Mug — Matte White', 14.50, 'ceramic-coffee-mug-matte-white.jpg', '12 oz stackable mug, dishwasher safe, minimalist shape.', 120),
('Spiral Notebook A5 — Lined', 9.49, 'spiral-notebook-a5-lined.jpg', '80 sheets micro-perforated, ivory paper, sturdy covers.', 60),
('Wireless Ergonomic Mouse', 34.99, 'wireless-ergonomic-mouse.jpg', 'Silent clicks, dual connectivity, contoured for long sessions.', 45),
('Mechanical Keyboard — RGB Compact', 89.00, 'mechanical-keyboard-rgb-compact.jpg', '75% layout, hot-swappable switches, braided USB-C cable.', 28),
('USB-C Hub 7-in-1', 42.00, 'usb-c-hub-seven-in-one.jpg', 'HDMI 4K, SD/microSD, pass-through charging, aluminum shell.', 55),
('Noise-Cancelling Over-Ear Headphones', 149.99, 'noise-cancelling-headphones-over-ear.jpg', 'Hybrid ANC, 30h playback, plush memory foam ear cushions.', 22),
('Insulated Water Bottle — 1L', 29.95, 'insulated-water-bottle-one-liter.jpg', 'Double-wall stainless, leakproof cap, fits standard cup holders.', 90),
('Aluminum Laptop Stand', 38.50, 'aluminum-laptop-stand-silver.jpg', 'Ventilated tilt design, rubber pads, folds flat for travel.', 40),
('LED Desk Lamp — Touch Dimming', 46.00, 'led-desk-lamp-touch-dimming.jpg', 'Warm-to-cool temps, memory brightness, USB charging port.', 35),
('Laptop Backpack — 15 inch', 72.00, 'laptop-backpack-fifteen-inch.jpg', 'Padded laptop sleeve, luggage pass-through, weather-resistant shell.', 33),
('Smartphone Tripod — Compact', 19.99, 'smartphone-tripod-compact.jpg', 'Flexible legs or Desk mode, Bluetooth remote slot, under 300g.', 70),
('Fitness Smartwatch', 119.00, 'fitness-smartwatch-black.jpg', 'Heart rate, sleep stages, workout modes, 7-day typical battery.', 18),
('Portable Bluetooth Speaker', 54.99, 'portable-bluetooth-speaker-teal.jpg', '360° sound, IPX7 waterproof, 12h playtime, USB-C charging.', 41),
('Scented Candle Set — Trio', 31.00, 'scented-candle-set-trio.jpg', 'Three 5oz soy candles: cedar, bergamot, vanilla bean.', 50),
('Desk Mat — Large Grey', 22.50, 'desk-mat-large-grey.jpg', 'Smooth cloth surface, stitched edges, non-slip rubber base.', 65),
('Webcam 1080p Autofocus', 64.00, 'webcam-1080p-autofocus.jpg', 'Built-in stereo mics, privacy shutter, clip-on monitor mount.', 30),
('USB Condenser Mic — Cardioid', 79.99, 'usb-condenser-microphone-cardioid.jpg', 'Plug-and-play, tap-to-mute, headphone monitoring jack.', 24),
('Wireless Charging Pad 15W', 27.00, 'wireless-charging-pad-fifteen-w.jpg', 'Fast charge compatible, soft silicone surface, LED status ring.', 52),
('Desk Organizer Bamboo', 18.75, 'desk-organizer-bamboo.jpg', 'Compartments for pens, phone slot, natural bamboo finish.', 44);
