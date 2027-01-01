<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\StoreSetting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class StoreSeeder extends Seeder
{
    public function run(): void
    {
        // Admin & Customer Accounts
        User::updateOrCreate(
            ['email' => 'admin@azyvoro.store'],
            [
                'name' => 'Azyvoro Administrator',
                'password' => Hash::make('Admin@12345'),
                'phone' => '+92 300 0000001',
                'role' => 'admin',
                'city' => 'Lahore',
                'province' => 'Punjab',
            ]
        );

        User::updateOrCreate(
            ['email' => 'customer@azyvoro.store'],
            [
                'name' => 'Bilal Ahmed',
                'password' => Hash::make('Customer@12345'),
                'phone' => '+92 321 4567890',
                'role' => 'customer',
                'address' => 'House 14-B, Street 6, DHA Phase 5',
                'city' => 'Lahore',
                'province' => 'Punjab',
                'postal_code' => '54792',
            ]
        );

        // Store Settings
        $settings = [
            'store_name' => 'Azyvoro',
            'store_tagline' => 'Architectural & Industrial Electrical Supply',
            'store_email' => 'info@azyvoro.store',
            'store_phone' => '+92 300 8459210',
            'store_whatsapp' => '+92 300 8459210',
            'store_address' => 'Hall Road & Shah Alam Commercial Centre, Lahore, Pakistan',
            'announcement_bar' => 'Nationwide Delivery Across Pakistan · Free Shipping on Orders Above Rs. 25,000',
            'shipping_fee' => '350',
            'free_shipping_threshold' => '25000',
        ];

        foreach ($settings as $key => $value) {
            StoreSetting::setValue($key, $value);
        }

        // Brands
        $brandList = [
            ['name' => 'Pakistan Cables', 'country' => 'Pakistan'],
            ['name' => 'Schneider Electric', 'country' => 'France'],
            ['name' => 'Philips', 'country' => 'Netherlands'],
            ['name' => 'Inverex', 'country' => 'Pakistan'],
            ['name' => 'Pak Fan', 'country' => 'Pakistan'],
            ['name' => 'Clipsal', 'country' => 'Australia'],
            ['name' => 'Hikvision', 'country' => 'China'],
            ['name' => 'Osaka', 'country' => 'Pakistan'],
            ['name' => 'CHINT', 'country' => 'China'],
            ['name' => 'ABB', 'country' => 'Switzerland'],
        ];

        $brands = [];
        foreach ($brandList as $b) {
            $brands[$b['name']] = Brand::updateOrCreate(
                ['slug' => Str::slug($b['name'])],
                [
                    'name' => $b['name'],
                    'country' => $b['country'],
                    'is_active' => true,
                ]
            );
        }

        // 20 Required Categories + Subcategories
        $categoryDefinitions = [
            ['name' => 'Electrical Wires & Cables', 'featured' => true, 'image' => '/images/cat-wires.svg', 'desc' => 'Pure copper building wires, armored power cables, and flexible cords.', 'subs' => ['Single Core Building Wire', 'Armored Power Cables', 'Flexible & Submersible Cables']],
            ['name' => 'Switches & Sockets', 'featured' => true, 'image' => '/images/cat-switches.svg', 'desc' => 'Modular wall switches, universal sockets, dimmers, and architectural plates.', 'subs' => ['Modular Switch Plates', 'Power & USB Sockets', 'Industrial Plugs & Sockets']],
            ['name' => 'Circuit Breakers', 'featured' => true, 'image' => '/images/cat-breakers.svg', 'desc' => 'MCBs, MCCBs, RCCBs, and surge protection devices for residential and industrial panels.', 'subs' => ['MCB Miniature Breakers', 'MCCB Molded Case', 'RCCB & ELCB Earth Leakage']],
            ['name' => 'Distribution Boards', 'featured' => false, 'image' => '/images/cat-db.svg', 'desc' => 'Flush and surface-mounted metal and PVC distribution boxes.', 'subs' => ['Single Phase DB Boxes', 'Three Phase DB Boxes']],
            ['name' => 'LED Lights', 'featured' => true, 'image' => '/images/cat-lights.svg', 'desc' => 'Architectural downlights, COB spotlights, floodlights, and high-bay luminaires.', 'subs' => ['LED Panel & Downlights', 'Floodlights & Street Lights', 'Architectural Track Lights']],
            ['name' => 'Fans', 'featured' => true, 'image' => '/images/cat-fans.svg', 'desc' => 'Energy-saving inverter ceiling fans, exhaust fans, and pedestal fans.', 'subs' => ['Inverter Ceiling Fans', 'Exhaust & Ventilation Fans']],
            ['name' => 'Solar Products', 'featured' => true, 'image' => '/images/cat-solar.svg', 'desc' => 'Tier-1 monocrystalline N-Type solar panels, DC breakers, and mounting structures.', 'subs' => ['Monocrystalline Solar Panels', 'Solar DC Protection & Cables']],
            ['name' => 'UPS & Inverters', 'featured' => true, 'image' => '/images/cat-inverter.svg', 'desc' => 'Hybrid solar inverters, pure sine wave UPS systems, and voltage stabilizers.', 'subs' => ['Hybrid Solar Inverters', 'Pure Sine Wave UPS']],
            ['name' => 'Batteries', 'featured' => false, 'image' => '/images/cat-battery.svg', 'desc' => 'Deep-cycle tubular, lithium LiFePO4, and AGM backup batteries.', 'subs' => ['Tubular Batteries', 'Lithium LiFePO4 Batteries']],
            ['name' => 'Electrical Pipes', 'featured' => false, 'image' => '/images/cat-pipes.svg', 'desc' => 'UPVC rigid conduits, flexible corrugated pipes, and bends.', 'subs' => ['UPVC Rigid Conduits', 'Flexible Corrugated Pipes']],
            ['name' => 'Cable Trays', 'featured' => false, 'image' => '/images/cat-trays.svg', 'desc' => 'Galvanized perforated cable trays, ladder trays, and trunking.', 'subs' => ['Perforated Cable Trays', 'PVC Cable Trunking']],
            ['name' => 'Contactors & Relays', 'featured' => false, 'image' => '/images/cat-contactors.svg', 'desc' => 'AC magnetic contactors, thermal overload relays, and phase failure relays.', 'subs' => ['Magnetic Contactors', 'Overload & Protection Relays']],
            ['name' => 'Electric Motors', 'featured' => false, 'image' => '/images/cat-motors.svg', 'desc' => 'Single-phase and three-phase induction motors for pumps and machinery.', 'subs' => ['Three-Phase Induction Motors', 'Single-Phase Motors']],
            ['name' => 'Transformers', 'featured' => false, 'image' => '/images/cat-transformers.svg', 'desc' => 'Step-down control transformers and distribution transformers.', 'subs' => ['Control Transformers', 'Distribution Transformers']],
            ['name' => 'Generators', 'featured' => false, 'image' => '/images/cat-generators.svg', 'desc' => 'Petrol, gas, and diesel backup power generators with ATS panels.', 'subs' => ['Portable Petrol/Gas Generators', 'Diesel Standby Generators']],
            ['name' => 'Industrial Electrical Equipment', 'featured' => false, 'image' => '/images/cat-industrial.svg', 'desc' => 'VFDs, changeover switches, busbar chambers, and digital panel meters.', 'subs' => ['VFDs & Motor Starters', 'ATS & Changeover Switches']],
            ['name' => 'Smart Home Products', 'featured' => true, 'image' => '/images/cat-smart.svg', 'desc' => 'Wi-Fi touch switches, smart breakers, and energy monitoring meters.', 'subs' => ['Wi-Fi Smart Switches', 'Smart Energy Meters']],
            ['name' => 'CCTV & Security', 'featured' => false, 'image' => '/images/cat-cctv.svg', 'desc' => 'IP security cameras, NVR recorders, and video intercom systems.', 'subs' => ['IP & ColorVu Cameras', 'NVR & DVR Recorders']],
            ['name' => 'Electrical Tools', 'featured' => false, 'image' => '/images/cat-tools.svg', 'desc' => 'Digital clamp meters, insulated screwdrivers, crimpers, and testers.', 'subs' => ['Multimeters & Clamp Meters', 'Insulated Hand Tools']],
            ['name' => 'Accessories', 'featured' => false, 'image' => '/images/cat-accessories.svg', 'desc' => 'Cable lugs, glands, DIN rails, terminal blocks, and insulation tapes.', 'subs' => ['Lugs, Glands & Terminals', 'Tapes & Cable Ties']],
        ];

        $categoryMap = [];
        foreach ($categoryDefinitions as $index => $def) {
            $parent = Category::updateOrCreate(
                ['slug' => Str::slug($def['name'])],
                [
                    'name' => $def['name'],
                    'description' => $def['desc'],
                    'image' => $def['image'],
                    'meta_title' => $def['name'] . ' | Azyvoro Pakistan',
                    'meta_description' => $def['desc'],
                    'sort_order' => $index + 1,
                    'is_active' => true,
                    'is_featured' => $def['featured'],
                ]
            );

            $categoryMap[$def['name']] = $parent;

            foreach ($def['subs'] as $subIdx => $subName) {
                $sub = Category::updateOrCreate(
                    ['slug' => Str::slug($def['name'] . ' ' . $subName)],
                    [
                        'parent_id' => $parent->id,
                        'name' => $subName,
                        'description' => $subName . ' in ' . $def['name'],
                        'image' => $def['image'],
                        'sort_order' => $subIdx + 1,
                        'is_active' => true,
                        'is_featured' => false,
                    ]
                );
                $categoryMap[$subName] = $sub;
            }
        }

        // Sample Products across key categories
        $products = [
            [
                'cat' => 'Electrical Wires & Cables',
                'brand' => 'Pakistan Cables',
                'name' => 'Pakistan Cables 7/.029 (2.5mm) Pure Copper Wire — 90m Coil',
                'sku' => 'AZV-CAB-7029',
                'regular_price' => 14800,
                'sale_price' => 13650,
                'stock' => 45,
                'unit' => 'Coil (90m)',
                'warranty' => 'Lifetime Copper Purity Guarantee',
                'featured' => true,
                'image' => '/images/prod-wire.svg',
                'short' => '99.97% oxygen-free electrolytic copper PVC insulated building wire.',
                'specs' => ['Conductor' => '99.97% Pure Copper', 'Size' => '7/.029 (2.5 sq mm)', 'Voltage Grade' => '450/750V', 'Length' => '90 Meters', 'Insulation' => 'Flame-Retardant PVC'],
            ],
            [
                'cat' => 'Electrical Wires & Cables',
                'brand' => 'Pakistan Cables',
                'name' => 'Pakistan Cables 7/.044 (6.0mm) Main Line Copper Cable — 90m',
                'sku' => 'AZV-CAB-7044',
                'regular_price' => 34500,
                'sale_price' => 32200,
                'stock' => 22,
                'unit' => 'Coil (90m)',
                'warranty' => 'Lifetime Copper Purity Guarantee',
                'featured' => false,
                'image' => '/images/prod-wire.svg',
                'short' => 'Heavy-duty main distribution and AC feeder copper cable.',
                'specs' => ['Conductor' => 'Electrolytic Copper', 'Size' => '7/.044 (6.0 sq mm)', 'Voltage Grade' => '450/750V', 'Standard' => 'BS 6004 / IEC 60227'],
            ],
            [
                'cat' => 'Switches & Sockets',
                'brand' => 'Clipsal',
                'name' => 'Clipsal ZENcelo 4-Gang Modular Switch Plate — Matte Bronze',
                'sku' => 'AZV-SW-ZC4G',
                'regular_price' => 3850,
                'sale_price' => 3400,
                'stock' => 64,
                'unit' => 'Piece',
                'warranty' => '5 Years Replacement Warranty',
                'featured' => true,
                'image' => '/images/prod-switch.svg',
                'short' => 'Full-flat mechanical switch with architectural matte bronze finish.',
                'specs' => ['Rating' => '16AX 250V AC', 'Material' => 'Polycarbonate UV-Stabilized', 'Finish' => 'Matte Bronze', 'Standard' => 'IEC 60669-1'],
            ],
            [
                'cat' => 'Switches & Sockets',
                'brand' => 'Schneider Electric',
                'name' => 'Schneider AvatarOn 13A Multi-Standard Socket with Dual USB-C',
                'sku' => 'AZV-SK-AV13',
                'regular_price' => 4600,
                'sale_price' => null,
                'stock' => 38,
                'unit' => 'Piece',
                'warranty' => '5 Years Official Warranty',
                'featured' => false,
                'image' => '/images/prod-switch.svg',
                'short' => 'Child-shuttered universal power socket with integrated 20W USB-C charging.',
                'specs' => ['Rated Current' => '13A 250V', 'USB Output' => '5V/3A, 9V/2.22A', 'Safety' => 'Integrated Safety Shutter'],
            ],
            [
                'cat' => 'Circuit Breakers',
                'brand' => 'Schneider Electric',
                'name' => 'Schneider Acti9 iC60N 32A Double Pole MCB (6kA)',
                'sku' => 'AZV-CB-IC32DP',
                'regular_price' => 3200,
                'sale_price' => 2890,
                'stock' => 110,
                'unit' => 'Piece',
                'warranty' => '2 Years Official Warranty',
                'featured' => true,
                'image' => '/images/prod-breaker.svg',
                'short' => 'High-performance C-curve miniature circuit breaker with VisiTrip indicator.',
                'specs' => ['Poles' => '2P (Double Pole)', 'Rated Current' => '32A', 'Breaking Capacity' => '6kA / 10kA', 'Curve' => 'Type C'],
            ],
            [
                'cat' => 'Circuit Breakers',
                'brand' => 'CHINT',
                'name' => 'CHINT NL1-63 40A 30mA RCCB Earth Leakage Breaker',
                'sku' => 'AZV-CB-RCCB40',
                'regular_price' => 4950,
                'sale_price' => 4450,
                'stock' => 42,
                'unit' => 'Piece',
                'warranty' => '2 Years Warranty',
                'featured' => false,
                'image' => '/images/prod-breaker.svg',
                'short' => 'Residual current circuit breaker protecting against electric shock and earth faults.',
                'specs' => ['Sensitivity' => '30mA', 'Rated Current' => '40A', 'Poles' => '2P', 'Response Time' => '< 0.1s'],
            ],
            [
                'cat' => 'Distribution Boards',
                'brand' => 'ABB',
                'name' => 'ABB Mistral41F 18-Way Flush Distribution Board with Smoked Door',
                'sku' => 'AZV-DB-M18',
                'regular_price' => 11500,
                'sale_price' => 10400,
                'stock' => 19,
                'unit' => 'Unit',
                'warranty' => '3 Years Warranty',
                'featured' => false,
                'image' => '/images/prod-db.svg',
                'short' => 'IP41 flush-mounted enclosure with earth and neutral brass terminal bars.',
                'specs' => ['Modules' => '18-Way', 'Protection' => 'IP41', 'Mounting' => 'Flush Wall', 'Material' => 'Self-Extinguishing Thermoplastic'],
            ],
            [
                'cat' => 'LED Lights',
                'brand' => 'Philips',
                'name' => 'Philips Meson 18W Warm White Recessed LED Downlight (3000K)',
                'sku' => 'AZV-LED-MS18',
                'regular_price' => 1850,
                'sale_price' => 1590,
                'stock' => 150,
                'unit' => 'Piece',
                'warranty' => '2 Years Replacement Warranty',
                'featured' => true,
                'image' => '/images/prod-light.svg',
                'short' => 'EyeComfort flicker-free architectural recessed downlight with uniform diffuser.',
                'specs' => ['Power' => '18W', 'Luminous Flux' => '1400 lm', 'Color Temp' => '3000K Warm White', 'Cutout Size' => '150mm (6 inch)'],
            ],
            [
                'cat' => 'Fans',
                'brand' => 'Pak Fan',
                'name' => 'Pak Fan 56" BLDC Inverter Ceiling Fan — Matte Walnut & Brass',
                'sku' => 'AZV-FAN-BLDC56',
                'regular_price' => 16900,
                'sale_price' => 15200,
                'stock' => 28,
                'unit' => 'Unit',
                'warranty' => '5 Years Motor & PCB Warranty',
                'featured' => true,
                'image' => '/images/prod-fan.svg',
                'short' => '30-Watt ultra-low-consumption BLDC ceiling fan with RF remote control.',
                'specs' => ['Sweep' => '56 Inches (1400mm)', 'Power Consumption' => '30W Max', 'RPM' => '340 RPM', 'Control' => 'RF Remote (6 Speeds)'],
            ],
            [
                'cat' => 'Solar Products',
                'brand' => 'Inverex',
                'name' => 'Inverex N-Type TOPCon 585W Bifacial Solar Panel (Tier-1)',
                'sku' => 'AZV-SOL-585N',
                'regular_price' => 23500,
                'sale_price' => 21800,
                'stock' => 85,
                'unit' => 'Panel',
                'warranty' => '12 Years Product / 30 Years Linear Power',
                'featured' => true,
                'image' => '/images/prod-solar.svg',
                'short' => 'High-efficiency monocrystalline N-Type dual-glass bifacial PV module.',
                'specs' => ['Max Power' => '585W', 'Efficiency' => '22.65%', 'Cell Type' => 'N-Type TOPCon', 'Glass' => 'Dual Tempered Glass'],
            ],
            [
                'cat' => 'UPS & Inverters',
                'brand' => 'Inverex',
                'name' => 'Inverex Nitrox 6kW IP65 Hybrid Solar Inverter (Dual MPPT)',
                'sku' => 'AZV-INV-NX6K',
                'regular_price' => 265000,
                'sale_price' => 249000,
                'stock' => 11,
                'unit' => 'Unit',
                'warranty' => '5 Years Official Inverex Warranty',
                'featured' => true,
                'image' => '/images/prod-inverter.svg',
                'short' => 'Net-metering ready IP65 waterproof hybrid inverter with smart Wi-Fi monitoring.',
                'specs' => ['Rated Power' => '6000W', 'MPPT Trackers' => '2 Independent MPPTs', 'Protection' => 'IP65 Outdoor Rated', 'Battery Voltage' => '48V Lithium / Lead-Acid'],
            ],
            [
                'cat' => 'Batteries',
                'brand' => 'Osaka',
                'name' => 'Osaka TA-2500 Tall Tubular Solar & UPS Battery (230Ah)',
                'sku' => 'AZV-BAT-TA2500',
                'regular_price' => 64500,
                'sale_price' => 59900,
                'stock' => 16,
                'unit' => 'Unit',
                'warranty' => '1 Year Official Warranty',
                'featured' => false,
                'image' => '/images/prod-battery.svg',
                'short' => 'Heavy-duty deep-cycle tubular battery engineered for frequent load-shedding.',
                'specs' => ['Capacity' => '230Ah @ C20', 'Voltage' => '12V', 'Plate Type' => 'Tall Tubular', 'Application' => 'Solar & Home UPS'],
            ],
            [
                'cat' => 'Smart Home Products',
                'brand' => 'Schneider Electric',
                'name' => 'Azyvoro Smart Wi-Fi 3-Gang Glass Touch Switch (Neutral + No-Neutral)',
                'sku' => 'AZV-SMT-3G',
                'regular_price' => 5400,
                'sale_price' => 4850,
                'stock' => 33,
                'unit' => 'Piece',
                'warranty' => '2 Years Replacement Warranty',
                'featured' => true,
                'image' => '/images/prod-smart.svg',
                'short' => 'Tempered crystal glass smart switch compatible with Tuya, Alexa, and Google Home.',
                'specs' => ['Connectivity' => 'Wi-Fi 2.4GHz', 'Load' => '800W/Gang', 'Panel' => 'Tempered Crystal Glass'],
            ],
            [
                'cat' => 'CCTV & Security',
                'brand' => 'Hikvision',
                'name' => 'Hikvision 4MP ColorVu PoE Bullet Network Camera (30m Night Vision)',
                'sku' => 'AZV-SEC-HK4MP',
                'regular_price' => 18500,
                'sale_price' => 16800,
                'stock' => 24,
                'unit' => 'Unit',
                'warranty' => '2 Years Official Warranty',
                'featured' => false,
                'image' => '/images/prod-cctv.svg',
                'short' => '24/7 full-color imaging with built-in microphone and IP67 weatherproof housing.',
                'specs' => ['Resolution' => '4MP (2560 × 1440)', 'Power' => 'PoE (802.3af) / 12V DC', 'Ingress' => 'IP67 Weatherproof'],
            ],
            [
                'cat' => 'Electrical Tools',
                'brand' => 'CHINT',
                'name' => 'True-RMS Digital AC/DC Clamp Meter 600A with NCV',
                'sku' => 'AZV-TL-CLAMP600',
                'regular_price' => 7200,
                'sale_price' => 6450,
                'stock' => 30,
                'unit' => 'Piece',
                'warranty' => '1 Year Warranty',
                'featured' => false,
                'image' => '/images/prod-tool.svg',
                'short' => 'Auto-ranging True-RMS clamp multimeter with non-contact voltage detection.',
                'specs' => ['AC/DC Current' => 'Up to 600A', 'AC/DC Voltage' => 'Up to 600V', 'Safety Rating' => 'CAT III 600V'],
            ],
            [
                'cat' => 'Generators',
                'brand' => 'Inverex',
                'name' => '6.5kVA Copper-Winding Silent Inverter Generator (Key & Remote Start)',
                'sku' => 'AZV-GEN-6500',
                'regular_price' => 198000,
                'sale_price' => 185000,
                'stock' => 5,
                'unit' => 'Unit',
                'warranty' => '1 Year Engine & Alternator Warranty',
                'featured' => false,
                'image' => '/images/prod-generator.svg',
                'short' => '100% copper alternator AVR generator suitable for homes, clinics, and offices.',
                'specs' => ['Output' => '6.5 kVA / 5.2 kW', 'Winding' => '100% Copper', 'Fuel' => 'Petrol / LPG Kit Ready'],
            ],
        ];

        foreach ($products as $p) {
            $category = $categoryMap[$p['cat']] ?? Category::first();
            $brand = $brands[$p['brand']] ?? null;

            $product = Product::updateOrCreate(
                ['sku' => $p['sku']],
                [
                    'category_id' => $category->id,
                    'brand_id' => $brand?->id,
                    'name' => $p['name'],
                    'slug' => Str::slug($p['name']),
                    'short_description' => $p['short'],
                    'description' => $p['short'] . ' Supplied by Azyvoro Electrical Supply Pakistan with verified authenticity, factory-sealed packaging, and nationwide delivery.',
                    'specifications' => $p['specs'],
                    'regular_price' => $p['regular_price'],
                    'sale_price' => $p['sale_price'],
                    'stock_quantity' => $p['stock'],
                    'low_stock_threshold' => 5,
                    'unit' => $p['unit'],
                    'warranty' => $p['warranty'],
                    'is_featured' => $p['featured'],
                    'is_active' => true,
                    'meta_title' => $p['name'] . ' — Azyvoro',
                    'meta_description' => $p['short'],
                ]
            );

            if ($product->images()->count() === 0) {
                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => $p['image'],
                    'alt_text' => $p['name'],
                    'is_primary' => true,
                    'sort_order' => 0,
                ]);
            }
        }
    }
}
