<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('blogs')) {
            return;
        }

        $replacements = [
            'website-development-cost-india-2026' => [
                [
                    'image' => 'editor_1796629691_062Y5mfxBw.png',
                    'html' => <<<'HTML'
<div class="blog-table-wrapper">
    <table>
        <caption>Website Development Cost in India (2026)</caption>
        <thead>
            <tr>
                <th scope="col">Website type</th>
                <th scope="col">Typical cost in India (2026)</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Simple brochure site (5–8 pages)</td>
                <td>₹8,000 – ₹30,000</td>
            </tr>
            <tr>
                <td>WordPress business site</td>
                <td>₹15,000 – ₹65,000</td>
            </tr>
            <tr>
                <td>Ecommerce store</td>
                <td>₹30,000 – ₹1,50,000</td>
            </tr>
            <tr>
                <td>Custom web application</td>
                <td>₹75,000 – ₹5,00,000+</td>
            </tr>
        </tbody>
    </table>
</div>
<p><em>Illustrative market ranges, not quotations. Actual costs depend on project scope, features, integrations, design requirements and development complexity.</em></p>
HTML,
                ],
            ],
            'what-is-erp-software-and-does-your-business-need-it' => [
                [
                    'image' => 'editor_1794997622_8fyytaVmD8.png',
                    'html' => <<<'HTML'
<div class="blog-table-wrapper">
    <table>
        <caption>ERP Cost Comparison</caption>
        <thead>
            <tr>
                <th scope="col">Option</th>
                <th scope="col">Typical cost</th>
                <th scope="col">Best for</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Tally / Accounting Software</td>
                <td>₹750/month rental or ₹22,500 lifetime licence for Silver, plus GST</td>
                <td>Accounting, billing and basic business records</td>
            </tr>
            <tr>
                <td>Basic Cloud ERP</td>
                <td>₹1,500 – ₹8,000/month</td>
                <td>Small businesses needing connected business functions</td>
            </tr>
            <tr>
                <td>Mid-level Cloud ERP</td>
                <td>₹8,000 – ₹30,000+/month</td>
                <td>Growing teams and multi-department operations</td>
            </tr>
            <tr>
                <td>Custom ERP Development</td>
                <td>₹3 lakh – ₹15 lakh+ project cost</td>
                <td>Businesses with specific processes and requirements</td>
            </tr>
        </tbody>
    </table>
</div>
<p><em>Illustrative market ranges, not quotations. Actual ERP costs depend on users, modules, integrations and customisation requirements.</em></p>
HTML,
                ],
            ],
            'custom-software-vs-off-the-shelf-which-is-better-for-your-business' => [
                [
                    'image' => 'editor_1794828603_rPR0EON4u5.png',
                    'html' => <<<'HTML'
<div class="blog-table-wrapper">
    <table>
        <caption>Custom Software vs Off-the-Shelf: 9 Important Differences</caption>
        <thead>
            <tr>
                <th scope="col">Factor</th>
                <th scope="col">Off-the-shelf</th>
                <th scope="col">Custom</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>1. Initial Cost</td>
                <td>Usually lower</td>
                <td>Usually higher</td>
            </tr>
            <tr>
                <td>2. Business Fit</td>
                <td>Uses standard features</td>
                <td>Built around your workflow</td>
            </tr>
            <tr>
                <td>3. Development Time</td>
                <td>Ready to use quickly</td>
                <td>Requires planning and development</td>
            </tr>
            <tr>
                <td>4. Ownership</td>
                <td>Usually licensed or subscription-based</td>
                <td>Ownership rights depend on the contract</td>
            </tr>
            <tr>
                <td>5. Scalability</td>
                <td>Limited to available plans and features</td>
                <td>Can be extended as requirements grow</td>
            </tr>
            <tr>
                <td>6. Support</td>
                <td>Depends on the software provider</td>
                <td>Can be arranged with your development team</td>
            </tr>
            <tr>
                <td>7. Integration</td>
                <td>Only supported integrations may be available</td>
                <td>Can be designed for required integrations</td>
            </tr>
            <tr>
                <td>8. Flexibility</td>
                <td>Changes may be limited</td>
                <td>Features can be modified as needed</td>
            </tr>
            <tr>
                <td>9. Long-term Cost</td>
                <td>Subscription and upgrade costs can add up</td>
                <td>Maintenance and development costs need planning</td>
            </tr>
        </tbody>
    </table>
</div>
HTML,
                ],
                [
                    'image' => 'editor_1794829350_pLICqBhHZ6.png',
                    'html' => <<<'HTML'
<div class="blog-table-wrapper">
    <table>
        <caption>Five-Year Cost Comparison: Ready-made vs Custom Software</caption>
        <thead>
            <tr>
                <th scope="col">Cost Item</th>
                <th scope="col">Ready-made Software</th>
                <th scope="col">Custom Software</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Initial setup or development</td>
                <td>₹20,000</td>
                <td>₹5,00,000</td>
            </tr>
            <tr>
                <td>Monthly subscription or hosting</td>
                <td>₹12,000</td>
                <td>₹3,000</td>
            </tr>
            <tr>
                <td>Annual maintenance</td>
                <td>Included in subscription</td>
                <td>₹50,000</td>
            </tr>
            <tr>
                <td>Five-year recurring cost</td>
                <td>₹7,20,000</td>
                <td>₹3,70,000</td>
            </tr>
            <tr>
                <td>Estimated five-year total</td>
                <td>₹7,20,000</td>
                <td>₹8,60,000</td>
            </tr>
        </tbody>
    </table>
</div>
<p><em>Illustrative five-year cost comparison. Actual costs depend on licensing terms, user count, hosting and maintenance scope.</em></p>
HTML,
                ],
            ],
            'seo-vs-google-ads-which-is-better-for-your-business-in-india' => [
                [
                    'image' => 'editor_1797403758_s81afpw0k6.png',
                    'html' => <<<'HTML'
<div class="blog-table-wrapper">
    <table>
        <caption>Illustrative Google Ads Monthly Advertising Budget in India</caption>
        <thead>
            <tr>
                <th scope="col">Business size / campaign scope</th>
                <th scope="col">Monthly budget</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Small local campaigns and initial testing</td>
                <td>₹8,000 – ₹15,000</td>
            </tr>
            <tr>
                <td>Testing more keywords and locations</td>
                <td>₹15,000 – ₹25,000</td>
            </tr>
            <tr>
                <td>Wider targeting and campaign optimisation</td>
                <td>₹25,000 – ₹50,000</td>
            </tr>
        </tbody>
    </table>
</div>
<p><em>Illustrative monthly advertising budgets, not quotations. Actual ad spend depends on industry competition, location targeting and campaign goals.</em></p>
HTML,
                ],
                [
                    'image' => 'editor_1797403825_xsrAS5TYdL.png',
                    'html' => <<<'HTML'
<div class="blog-table-wrapper">
    <table>
        <caption>Illustrative Google Ads Cost per Lead by Industry in India</caption>
        <thead>
            <tr>
                <th scope="col">Industry</th>
                <th scope="col">Cost per lead</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Local services</td>
                <td>₹200 – ₹800</td>
            </tr>
            <tr>
                <td>Education and coaching</td>
                <td>₹300 – ₹1,000</td>
            </tr>
            <tr>
                <td>Healthcare</td>
                <td>₹400 – ₹1,500</td>
            </tr>
            <tr>
                <td>Real estate</td>
                <td>₹800 – ₹2,500</td>
            </tr>
            <tr>
                <td>B2B services and software</td>
                <td>₹800 – ₹3,000+</td>
            </tr>
        </tbody>
    </table>
</div>
<p><em>Illustrative cost-per-lead ranges; actual costs are not guaranteed and vary by industry, keyword competition and landing-page conversion rate.</em></p>
HTML,
                ],
            ],
            'mobile-app-development-cost-india' => [
                [
                    'image' => 'editor_1797415480_cnQwweAPyB.webp',
                    'html' => <<<'HTML'
<div class="blog-table-wrapper">
    <table>
        <caption>Upfront and Ongoing Mobile App Costs Beyond Development</caption>
        <thead>
            <tr>
                <th scope="col">Upfront costs beyond development</th>
                <th scope="col">Ongoing costs after launch</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Google Play Store: ₹2,000 (one-time)</td>
                <td>Server/cloud hosting: ₹3,000–₹30,000+/month</td>
            </tr>
            <tr>
                <td>Apple Developer Program: ₹8,000/year</td>
                <td>App maintenance &amp; updates: ₹10,000–₹50,000/month</td>
            </tr>
            <tr>
                <td>SSL certificates: ₹0–₹8,000/year</td>
                <td>OS updates: ₹20,000–₹1,00,000/year</td>
            </tr>
            <tr>
                <td>Third-party API setup fees: varies</td>
                <td>Push notification service: ₹0–₹5,000/month</td>
            </tr>
            <tr>
                <td>Payment gateway setup: ₹0–₹5,000</td>
                <td>Analytics platform: ₹0–₹10,000/month</td>
            </tr>
        </tbody>
    </table>
</div>
<p><em>Illustrative third-party platform, infrastructure and maintenance ranges; actual expenses depend on app scale, active users and selected providers.</em></p>
HTML,
                ],
            ],
            'how-to-choose-a-website-development-company' => [
                [
                    'image' => 'editor_1793686940_dJTZrg8N0n.png',
                    'html' => <<<'HTML'
<div class="blog-table-wrapper">
    <table>
        <caption>Indicative Website Price Ranges in India</caption>
        <thead>
            <tr>
                <th scope="col">Website Type</th>
                <th scope="col">Indicative Price Range</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Basic Website</td>
                <td>₹5,000 – ₹15,000</td>
            </tr>
            <tr>
                <td>Small Business Website</td>
                <td>₹15,000 – ₹40,000</td>
            </tr>
            <tr>
                <td>Professional Custom Website</td>
                <td>₹40,000 – ₹1,00,000</td>
            </tr>
            <tr>
                <td>Advanced Website or Web Application</td>
                <td>₹1,00,000 – ₹2,00,000+</td>
            </tr>
        </tbody>
    </table>
</div>
<p><em>Illustrative market ranges, not quotations. Actual costs depend on scope, design customisation and required integrations.</em></p>
HTML,
                ],
            ],
            'how-to-run-google-ads-for-your-business-in-india-2026-guide' => [
                [
                    'image' => 'editor_1797490838_rxs9uxOdQP.webp',
                    'html' => <<<'HTML'
<div class="blog-table-wrapper">
    <table>
        <caption>Realistic Google Ads Budgets for Indian Businesses</caption>
        <thead>
            <tr>
                <th scope="col">Business Type</th>
                <th scope="col">Monthly Budget (₹)</th>
                <th scope="col">Avg. CPC (₹)</th>
                <th scope="col">Est. Monthly Clicks</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Local service business (Kanpur/UP)</td>
                <td>₹5,000 – ₹15,000</td>
                <td>₹10–₹40</td>
                <td>125–1,500</td>
            </tr>
            <tr>
                <td>SME B2B services</td>
                <td>₹15,000 – ₹50,000</td>
                <td>₹20–₹80</td>
                <td>190–2,500</td>
            </tr>
            <tr>
                <td>eCommerce (product-based)</td>
                <td>₹20,000 – ₹1,00,000</td>
                <td>₹5–₹30</td>
                <td>670–20,000</td>
            </tr>
            <tr>
                <td>Real estate</td>
                <td>₹30,000 – ₹1,50,000</td>
                <td>₹50–₹200</td>
                <td>150–3,000</td>
            </tr>
            <tr>
                <td>Legal / finance / insurance</td>
                <td>₹50,000 – ₹3,00,000</td>
                <td>₹100–₹500+</td>
                <td>100–3,000</td>
            </tr>
            <tr>
                <td>Education / coaching</td>
                <td>₹10,000 – ₹50,000</td>
                <td>₹15–₹60</td>
                <td>170–3,300</td>
            </tr>
        </tbody>
    </table>
</div>
<p><em>Illustrative advertising budget and click estimates; actual CPC and clicks vary by keyword competition, Quality Score and targeting settings.</em></p>
HTML,
                ],
            ],
        ];

        foreach ($replacements as $slug => $items) {
            $blog = DB::table('blogs')->where('slug', $slug)->first(['id', 'content']);
            if (! $blog || ! is_string($blog->content) || $blog->content === '') {
                continue;
            }

            $content = $blog->content;
            $changed = false;

            foreach ($items as $item) {
                $quotedImage = preg_quote($item['image'], '/');
                $wrappedPattern = '/(?:<p[^>]*>\s*)?<img[^>]*src="[^"]*' . $quotedImage . '"[^>]*>(?:\s*<\/p>)?/iu';

                if (preg_match($wrappedPattern, $content)) {
                    $content = preg_replace($wrappedPattern, $item['html'], $content, 1) ?? $content;
                    $changed = true;
                }
            }

            if ($changed && $content !== $blog->content) {
                $updates = [
                    'content' => $content,
                    'updated_at' => now(),
                ];

                if (Schema::hasColumn('blogs', 'content_updated_at')) {
                    $updates['content_updated_at'] = now();
                }

                DB::table('blogs')->where('id', $blog->id)->update($updates);
            }
        }
    }

    public function down(): void
    {
        // Semantic HTML table conversions are forward-only.
    }
};
