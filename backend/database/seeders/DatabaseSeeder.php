<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Faq;
use Illuminate\Database\Seeder;

/** The catalogue and FAQs from the original site. Does nothing once the catalogue has content. */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (Category::exists()) {
            return;
        }

        foreach ($this->catalogue() as $i => [$category, $products]) {
            $model = Category::create($category + ['sort' => ($i + 1) * 10]);
            foreach ($products as $j => $product) {
                $model->products()->create($product + ['sort' => ($j + 1) * 10]);
            }
        }

        foreach ($this->faqs() as $i => [$question, $answer, $home]) {
            Faq::create(['question' => $question, 'answer' => $answer, 'show_on_home' => $home, 'sort' => ($i + 1) * 10]);
        }
    }

    private function specs(array $pairs): array
    {
        return array_map(fn ($label, $value) => compact('label', 'value'), array_keys($pairs), $pairs);
    }

    private function catalogue(): array
    {
        return [
            [
                ['slug' => 'masks', 'name' => 'Face Masks', 'label' => 'Masks', 'home_sort' => 10,
                    'summary' => '3-ply · Non-woven PP · 50 pcs/box',
                    'description' => 'Everyday protection for clinical, food-handling and general use.'],
                [[
                    'slug' => 'face-mask', 'name' => '3-Ply Face Mask', 'image' => 'assets/img/face-mask', 'catalogue_page' => 3,
                    'description' => 'A three-layer disposable mask with soft ear loops and a pleated design for a comfortable, close fit over the nose and mouth.',
                    'features' => ['3-layer protection', 'Ear-loop fit', 'Pleated design'],
                    'specs' => $this->specs(['Material' => 'Non-woven PP', 'Layers' => '3-ply', 'Packing' => '50 pieces per box']),
                    'colours' => ['Blue', 'White', 'Black'],
                    'material' => 'Non-woven PP, 3-ply', 'packing' => '50 pcs / box',
                ]],
            ],
            [
                ['slug' => 'caps', 'name' => 'Hair Nets & Caps', 'label' => 'Caps', 'home_sort' => 50,
                    'summary' => 'Hairnet & hood cap · 100 pcs/pack',
                    'description' => 'Keep hair contained in theatres, wards, kitchens and production areas.'],
                [[
                    'slug' => 'hairnet', 'name' => 'Hairnet', 'code' => 'HRC-10BL/WT', 'image' => 'assets/img/hair-net', 'catalogue_page' => 4,
                    'description' => 'A lightweight bouffant-style cap with an elastic edge that holds all the hair under it.',
                    'features' => ['Elastic edge', 'Lightweight', 'Breathable'],
                    'specs' => $this->specs(['Material' => 'Non-woven PP', 'Thickness' => '15 GSM', 'Packing' => '100 pieces per pack']),
                    'colours' => ['Blue', 'White'],
                    'material' => 'Non-woven PP', 'thickness' => '15 GSM', 'packing' => '100 pcs / pack',
                ], [
                    'slug' => 'hood-cap', 'name' => 'Hood Cap', 'image' => 'assets/img/hood-cap', 'catalogue_page' => 4,
                    'description' => 'A full hood that covers the hair, ears, nose and mouth, with an elastic-edged opening for the eyes. Suited to cleanrooms and high-hygiene areas.',
                    'features' => ['Full head & face cover', 'Elastic eye opening'],
                    'specs' => $this->specs(['Material' => 'Non-woven PP', 'Thickness' => '12 GSM', 'Packing' => '100 pieces per pack']),
                    'colours' => ['Blue'],
                    'material' => 'Non-woven PP', 'thickness' => '12 GSM', 'packing' => '100 pcs / pack',
                ]],
            ],
            [
                ['slug' => 'shoe-covers', 'name' => 'Shoe Covers', 'label' => 'Shoecovers', 'home_sort' => 40,
                    'summary' => 'Regular & anti-slip · 100 pcs/pack',
                    'description' => 'Keep floors clean and stop contaminants being carried between areas.'],
                [[
                    'slug' => 'shoe-cover', 'name' => 'Regular Shoe Cover', 'tag' => 'REGULAR', 'image' => 'assets/img/shoe-cover', 'catalogue_page' => 5,
                    'description' => 'A disposable overshoe with an elastic opening that slips easily over most footwear.',
                    'features' => ['Elastic opening', 'Fits most shoes'],
                    'specs' => $this->specs(['Material' => 'Non-woven PP', 'Packing' => '100 pieces per pack']),
                    'colours' => ['Blue'],
                    'material' => 'Non-woven PP', 'packing' => '100 pcs / pack',
                ], [
                    'slug' => 'shoe-cover-anti-slip', 'name' => 'Anti-Slip Shoe Cover', 'tag' => 'ANTI-SLIP', 'tag_accent' => true, 'image' => 'assets/img/shoe-cover', 'catalogue_page' => 5,
                    'description' => 'The same easy-fit overshoe with a textured anti-slip sole for wet or smooth floors.',
                    'features' => ['Anti-slip sole', 'Elastic opening'],
                    'specs' => $this->specs(['Material' => 'Non-woven PP', 'Sole' => 'Anti-slip textured', 'Packing' => '100 pieces per pack']),
                    'colours' => ['Blue'],
                    'material' => 'Non-woven PP, anti-slip sole', 'packing' => '100 pcs / pack',
                ]],
            ],
            [
                ['slug' => 'gowns', 'name' => 'Gowns', 'label' => 'Gowns', 'home_sort' => 30,
                    'summary' => '50–60 GSM PP · One size fits most',
                    'description' => 'Full-body protection for clinical staff, visitors and procedures.'],
                [[
                    'slug' => 'gown', 'name' => 'Non-woven Gown', 'image' => 'assets/img/gown', 'catalogue_page' => 6,
                    'description' => 'A long-sleeved gown with elastic cuffs and waist ties, giving full front coverage.',
                    'features' => ['Elastic cuffs', 'Waist ties', 'Velcro collar', 'Full coverage'],
                    'specs' => $this->specs(['Material' => 'Non-woven PP', 'Thickness' => '50–60 GSM', 'Sizes' => 'One size fits most', 'Cuffs' => 'Elastic']),
                    'colours' => ['Blue'],
                    'material' => 'Non-woven PP', 'thickness' => '50–60 GSM', 'packing' => 'One size fits most',
                ]],
            ],
            [
                ['slug' => 'aprons', 'name' => 'Aprons', 'label' => 'Aprons', 'home_sort' => 20,
                    'summary' => '120 GSM HDPE · 60″ × 30″',
                    'description' => 'Waterproof, full-length protection for care, cleaning and food handling.'],
                [[
                    'slug' => 'apron', 'name' => 'Full-Length Apron', 'code' => 'APN-30NS', 'image' => 'assets/img/apron', 'catalogue_page' => 7,
                    'description' => 'A heavy-duty polyethylene apron with neck loop and waist ties. It keeps fluids and splashes off clothing.',
                    'features' => ['Fluid resistant', 'Neck loop & ties', 'Heavy duty'],
                    'specs' => $this->specs(['Material' => 'Heavy-duty HDPE', 'Thickness' => '120 GSM', 'Size' => '60″ × 30″ (152.4 × 76.2 cm)']),
                    'colours' => ['White'],
                    'material' => 'Heavy-duty HDPE', 'thickness' => '120 GSM', 'packing' => '60″ × 30″ (152.4 × 76.2 cm)',
                ]],
            ],
        ];
    }

    private function faqs(): array
    {
        return [
            ['Are you a manufacturer or a trading company?', 'We are a manufacturer. Supreme Med (Pvt) Ltd has made disposable protective wear in its own factory at 38/2 Athurugiriya Road, Kottawa, Sri Lanka, since 2011.', true],
            ['Which products can I order in bulk?', '3-ply face masks, hairnets, hood caps, regular and anti-slip shoe covers, non-woven gowns and full-length HDPE aprons. Full specifications are on our [products page](products.html) and in the downloadable catalogue.', false],
            ['What is the minimum order quantity?', 'It depends on the product and packing. Tell us the quantity you need and we will confirm the minimum order in your quotation.', true],
            ['Can I get samples before placing an order?', "Contact our sales team about samples for the products you are interested in, and we will advise on what's available.", true],
            ['Do you supply outside Sri Lanka?', 'Yes. We supply healthcare facilities internationally as well as in Sri Lanka. Share your delivery country and we will advise on delivery when we quote.', true],
            ['Can you provide custom packing or branding?', "Tell us your packing or branding requirements and we will let you know what's possible for your order quantity.", false],
            ['Which certifications do you hold?', 'Our quality system is ISO 9001 and ISO 13485 certified and our production follows Good Manufacturing Practice (GMP). Ask our team for copies of the certificates.', false],
            ['How are prices and payment terms agreed?', 'Every order starts with a written quotation that sets out pricing, packing and lead time. Payment terms are agreed with each buyer and confirmed before production.', false],
        ];
    }
}
