<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class IndustryController extends Controller
{
    /**
     * Return structured industry definitions matching the 9 home page sectors
     * plus additional industry profiles.
     */
    public static function getIndustries(): array
    {
        return [
            'oil-gas-petrochemicals' => [
                'slug' => 'oil-gas-petrochemicals',
                'eyebrow' => 'Oil, Gas & Petrochemicals',
                'title' => 'Sourcing & supply for the oil, gas and petrochemical industry',
                'meta_title' => 'Oil, Gas & Petrochemicals Procurement & Equipment Supply — Pearlcon',
                'meta_description' => 'Pearlcon Business Services Limited is a UK-based sourcing, supplying, procurement and consultancy company specialised in supplying equipment, materials and OEM spare parts to the oil, gas and petrochemical industry worldwide.',
                'description' => 'Pearlcon Business Services Limited is a UK-based sourcing, supplying, procurement and consultancy company specialised in supplying and sourcing equipment, materials and OEM spare parts to the oil, gas and petrochemical industry worldwide.',
                'image' => 'assets/category/OilGasPetro.jpg',
                'image_alt' => 'Oil, gas and petrochemical industry',
                'why_title' => 'Why choose Pearlcon for your Oil, Gas & Petrochemical needs:',
                'why_points' => [
                    ['label' => 'Simplicity', 'text' => 'a single purchase order, a single invoice, a single point of contact.'],
                    ['label' => 'Global reach', 'text' => 'access to international suppliers without risk, with better technology, value and availability.'],
                    ['label' => 'Maximum efficiency', 'text' => 'goods delivered "on time in full", with continuous KPI measurement via regular structured reports.'],
                    ['label' => 'Comprehensive range', 'text' => 'a complete range of products, from everyday consumables to large capital equipment.'],
                ],
                'products_title' => 'Some products available for this industry',
                'products' => [
                    'Actuators', 'Bearings', 'Blowers & Fans', 'Bushings', 'Cathodic Protection',
                    'Equipment Couplings', 'Detectors', 'Filters', 'Fittings', 'Flanges',
                    'Gaskets', 'Gauges', 'Hoses', 'Instrumentation', 'Meters',
                    'Motors', 'Pipes', 'Pumps', 'Seals', 'Strainers',
                    'Switches', 'Thermocouples', 'Tubing', 'Valves',
                ],
                'footnote' => 'We combine our comprehensive expertise, experience and outcome-oriented approach to support our clients in achieving their procurement objectives.',
            ],
            'mining-drilling' => [
                'slug' => 'mining-drilling',
                'eyebrow' => 'Mining & Drilling',
                'title' => 'Sourcing & supply for mining & drilling',
                'meta_title' => 'Mining & Drilling Equipment Procurement & Spares — Pearlcon',
                'meta_description' => 'We supply rotating equipment and drilling consumables built for demanding site conditions across mining and drilling operations worldwide.',
                'description' => 'We supply rotating equipment and drilling consumables built for demanding site conditions across mining and drilling operations worldwide.',
                'image' => 'assets/category/miningand-drilling.jpg',
                'image_alt' => 'Mining and drilling industry',
                'why_title' => 'Why choose Pearlcon for your Mining & Drilling needs:',
                'why_points' => [
                    ['label' => 'Simplicity', 'text' => 'a single purchase order, a single invoice, a single point of contact.'],
                    ['label' => 'Global reach', 'text' => 'access to international suppliers without risk.'],
                    ['label' => 'Maximum efficiency', 'text' => 'on-time-in-full delivery with continuous KPI reporting.'],
                    ['label' => 'Comprehensive range', 'text' => 'from consumables to heavy capital equipment.'],
                ],
                'products_title' => 'Some products available for this industry',
                'products' => [
                    'Drilling Consumables', 'Rotating Equipment', 'Bits & Tooling',
                    'Wear Parts', 'Conveyor Components', 'Safety Equipment',
                ],
                'footnote' => 'We combine our comprehensive expertise, experience and outcome-oriented approach to support our clients in achieving their procurement objectives.',
            ],
            'industrial-process-plants' => [
                'slug' => 'industrial-process-plants',
                'eyebrow' => 'Industrial & Process Plants',
                'title' => 'Sourcing & supply for industrial & process plants',
                'meta_title' => 'Industrial & Process Plants Procurement & Spares — Pearlcon',
                'meta_description' => 'Materials are sourced to client drawings, samples and specification, tailored to the exacting demands of continuous production environments.',
                'description' => 'Materials are sourced to client drawings, samples and specification, tailored to the exacting demands of continuous production environments.',
                'image' => 'assets/category/cement.jpg',
                'image_alt' => 'Industrial and process plants',
                'why_title' => 'Why choose Pearlcon for your Industrial Plant needs:',
                'why_points' => [
                    ['label' => 'Simplicity', 'text' => 'a single purchase order, a single invoice, a single point of contact.'],
                    ['label' => 'Global reach', 'text' => 'access to international suppliers without risk.'],
                    ['label' => 'Maximum efficiency', 'text' => 'on-time-in-full delivery with continuous KPI reporting.'],
                    ['label' => 'Comprehensive range', 'text' => 'from everyday consumables to large capital equipment.'],
                ],
                'products_title' => 'Some products available for this industry',
                'products' => [
                    'Process Equipment', 'Rotating Machinery', 'Instrumentation',
                    'Control Systems', 'Spare Parts', 'Capital Equipment',
                ],
                'footnote' => 'We combine our comprehensive expertise, experience and outcome-oriented approach to support our clients in achieving their procurement objectives.',
            ],
            'railways' => [
                'slug' => 'railways',
                'eyebrow' => 'Railways',
                'title' => 'Sourcing & supply for rolling stock and rail infrastructure',
                'meta_title' => 'Railways Procurement & Rolling Stock Components — Pearlcon',
                'meta_description' => 'Pearlcon supplies rolling stock and rail infrastructure components, OEM spares and safety-critical equipment sourced globally including through pearlconrail.co.uk.',
                'description' => 'Pearlcon supports rail operators, rolling stock maintainers and infrastructure contractors with certified rolling stock components, trackside equipment and OEM spare parts sourced through our dedicated rail supply division and pearlconrail.co.uk.',
                'image' => 'assets/category/images (2).jpg',
                'image_alt' => 'Railways rolling stock and infrastructure',
                'why_title' => 'Why choose Pearlcon for your Railways needs:',
                'why_points' => [
                    ['label' => 'Simplicity', 'text' => 'a single purchase order, a single invoice, a single point of contact.'],
                    ['label' => 'Global reach', 'text' => 'access to approved European, UK and international rail OEMs without supplier-management risk.'],
                    ['label' => 'Maximum efficiency', 'text' => 'on-time-in-full delivery with continuous KPI reporting and full traceability.'],
                    ['label' => 'Comprehensive range', 'text' => 'from routine MRO consumables to rolling stock and track infrastructure assemblies.'],
                ],
                'products_title' => 'Some products available for this industry',
                'products' => [
                    'Rolling Stock Components', 'Braking & Bogie Parts', 'Signalling Equipment',
                    'Track & Infrastructure Hardware', 'Traction & Electrical Spares', 'HVAC & Cabin Systems',
                    'Fasteners & Couplings', 'Maintenance Tooling',
                ],
                'footnote' => 'We combine our comprehensive expertise, experience and outcome-oriented approach to support our clients in achieving their procurement objectives.',
            ],
            'water-waste-water' => [
                'slug' => 'water-waste-water',
                'eyebrow' => 'Water & Waste Water',
                'title' => 'Sourcing & supply for water & waste water treatment',
                'meta_title' => 'Water & Waste Water Equipment Procurement — Pearlcon',
                'meta_description' => 'We supply pumps, valves and treatment equipment for municipal and industrial water, waste water and irrigation plants worldwide.',
                'description' => 'We supply pumps, valves and treatment equipment for municipal and industrial water, waste water and irrigation projects worldwide.',
                'image' => 'assets/category/irrigation.jpg',
                'image_alt' => 'Water and waste water treatment',
                'why_title' => 'Why choose Pearlcon for your Water & Waste Water needs:',
                'why_points' => [
                    ['label' => 'Simplicity', 'text' => 'a single purchase order, a single invoice, a single point of contact.'],
                    ['label' => 'Global reach', 'text' => 'access to international suppliers without risk.'],
                    ['label' => 'Maximum efficiency', 'text' => 'on-time-in-full delivery with continuous KPI reporting.'],
                    ['label' => 'Comprehensive range', 'text' => 'from consumables to full treatment plant equipment.'],
                ],
                'products_title' => 'Some products available for this industry',
                'products' => [
                    'Pumps', 'Valves', 'Treatment Systems',
                    'Piping', 'Meters', 'Irrigation Controls',
                ],
                'footnote' => 'We combine our comprehensive expertise, experience and outcome-oriented approach to support our clients in achieving their procurement objectives.',
            ],
            'chemicals-lubricants' => [
                'slug' => 'chemicals-lubricants',
                'eyebrow' => 'Chemicals & Lubricants',
                'title' => 'Sourcing & supply for chemicals & lubricants',
                'meta_title' => 'Chemicals & Lubricants Procurement & Supply — Pearlcon',
                'meta_description' => 'We maintain vetted vendor relationships across specialty and bulk chemical supply, helping plants secure reliable, compliant stock at the right value.',
                'description' => 'We maintain vetted vendor relationships across specialty and bulk chemical supply, helping plants secure reliable, compliant stock at the right value.',
                'image' => 'assets/category/chemicals.jpg',
                'image_alt' => 'Chemicals and lubricants supply',
                'why_title' => 'Why choose Pearlcon for your Chemicals & Lubricants needs:',
                'why_points' => [
                    ['label' => 'Simplicity', 'text' => 'a single purchase order, a single invoice, a single point of contact.'],
                    ['label' => 'Global reach', 'text' => 'international suppliers with quality and compliance oversight.'],
                    ['label' => 'Maximum efficiency', 'text' => 'on-time-in-full delivery with continuous KPI reporting.'],
                    ['label' => 'Comprehensive range', 'text' => 'from everyday consumables to bulk chemical supply.'],
                ],
                'products_title' => 'Some products available for this industry',
                'products' => [
                    'Industrial Lubricants', 'Specialty Chemicals', 'Solvents',
                    'Corrosion Inhibitors', 'Cleaning Agents', 'Bulk Storage Solutions',
                ],
                'footnote' => 'We combine our comprehensive expertise, experience and outcome-oriented approach to support our clients in achieving their procurement objectives.',
            ],
            'manufacturing-plants' => [
                'slug' => 'manufacturing-plants',
                'eyebrow' => 'Manufacturing Plants',
                'title' => 'Sourcing & supply for continuous manufacturing plants',
                'meta_title' => 'Manufacturing Plants MRO & Capital Equipment Supply — Pearlcon',
                'meta_description' => 'Consumables and capital equipment for continuous production lines, helping manufacturing plants minimize downtime and consolidate vendor spend.',
                'description' => 'We supply consumables, critical spare parts and capital equipment for continuous production lines, helping manufacturing operations reduce downtime, streamline MRO purchasing and consolidate multi-vendor spend.',
                'image' => 'assets/category/download.jpg',
                'image_alt' => 'Manufacturing plants production lines',
                'why_title' => 'Why choose Pearlcon for your Manufacturing Plant needs:',
                'why_points' => [
                    ['label' => 'Simplicity', 'text' => 'a single purchase order, a single invoice, a single point of contact.'],
                    ['label' => 'Global reach', 'text' => 'access to OEM and specialist machinery part suppliers worldwide.'],
                    ['label' => 'Maximum efficiency', 'text' => 'on-time-in-full delivery with continuous KPI reporting.'],
                    ['label' => 'Comprehensive range', 'text' => 'from everyday MRO consumables to production line machinery spares.'],
                ],
                'products_title' => 'Some products available for this industry',
                'products' => [
                    'Production Line Spares', 'Pneumatic & Hydraulic Parts', 'Motors & Gearboxes',
                    'Bearings & Seals', 'Automation & PLCs', 'Filtration Systems',
                    'MRO Consumables', 'Safety & PPE Equipment',
                ],
                'footnote' => 'We combine our comprehensive expertise, experience and outcome-oriented approach to support our clients in achieving their procurement objectives.',
            ],
            'lab-medical-equipment' => [
                'slug' => 'lab-medical-equipment',
                'eyebrow' => 'Lab & Medical Equipment',
                'title' => 'Sourcing & supply for laboratory & medical equipment',
                'meta_title' => 'Laboratory & Medical Equipment Sourcing & Supply — Pearlcon',
                'meta_description' => 'We provide instrumentation and controlled sourcing to support UK and international laboratory and medical device supply requirements.',
                'description' => 'We provide instrumentation and controlled sourcing to support UK and international laboratory and medical device supply requirements.',
                'image' => 'assets/category/medical.jpg',
                'image_alt' => 'Laboratory and medical equipment',
                'why_title' => 'Why choose Pearlcon for your Lab & Medical Equipment needs:',
                'why_points' => [
                    ['label' => 'Simplicity', 'text' => 'a single purchase order, a single invoice, a single point of contact.'],
                    ['label' => 'Global reach', 'text' => 'access to international suppliers without risk.'],
                    ['label' => 'Maximum efficiency', 'text' => 'on-time-in-full delivery with continuous KPI reporting.'],
                    ['label' => 'Comprehensive range', 'text' => 'from consumables to precision instrumentation.'],
                ],
                'products_title' => 'Some products available for this industry',
                'products' => [
                    'Analytical Instruments', 'Lab Consumables', 'Calibration Equipment', 'Medical Devices',
                ],
                'footnote' => 'We combine our comprehensive expertise, experience and outcome-oriented approach to support our clients in achieving their procurement objectives.',
            ],
            'low-cost-country-sourcing' => [
                'slug' => 'low-cost-country-sourcing',
                'eyebrow' => 'Low Cost Country Sourcing',
                'title' => 'Bridging Asia Pacific & Indian manufacturing capacity',
                'meta_title' => 'Low Cost Country Supply & Sourcing — Pearlcon',
                'meta_description' => 'We connect our clients to Asia Pacific and Indian manufacturing capacity, helping bring competitive, quality-controlled production into the global supply chain.',
                'description' => 'We connect our clients to Asia Pacific and Indian manufacturing capacity, helping bring competitive, quality-controlled production into the global supply chain.',
                'image' => 'assets/category/handshake.jpg',
                'image_alt' => 'Low cost country supply and sourcing',
                'why_title' => 'Why choose Pearlcon for Low Cost Country Sourcing:',
                'why_points' => [
                    ['label' => 'Simplicity', 'text' => 'a single purchase order, a single invoice, a single point of contact.'],
                    ['label' => 'Global reach', 'text' => 'access to international suppliers without risk.'],
                    ['label' => 'Maximum efficiency', 'text' => 'on-time-in-full delivery with continuous KPI reporting.'],
                    ['label' => 'Quality control', 'text' => 'factory and product inspection by our own engineers.'],
                ],
                'products_title' => 'Some products available through this route',
                'products' => [
                    'Custom Fabrication', 'Bulk Consumables', 'Capital Equipment', 'OEM Components',
                ],
                'footnote' => 'We combine our comprehensive expertise, experience and outcome-oriented approach to support our clients in achieving their procurement objectives.',
            ],
        ];
    }

    /**
     * Show a dedicated industry detail page.
     */
    public function show(string $slug)
    {
        $industries = self::getIndustries();

        if (!isset($industries[$slug])) {
            abort(404);
        }

        $industry = $industries[$slug];

        return view('industry-detail', compact('industry', 'industries'));
    }
}
