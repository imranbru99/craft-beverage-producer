<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\KnowledgeArticle;
use App\Models\Payment;
use App\Models\Post;
use App\Models\Product;
use App\Models\Project;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '(503) 555-0711',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@amberlinecraft.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(503) 555-0711',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'line@amberlinecraft.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(503) 555-0711',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Amberline Craft Works',
            'company_phone' => '(503) 555-0711',
            'company_email' => 'hello@amberlinecraft.example',
            'whatsapp' => '15035550711',
            'service_area' => 'Portland, Beaverton, Gresham, Vancouver WA & Willamette Valley',
            'tax_rate' => '0.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'RTD 12oz 24-pack', 'sku' => 'BV-RTD24', 'category' => 'product', 'unit_cost' => 18, 'unit_price' => 42, 'stock_qty' => 220],
            ['name' => 'Private Label Setup', 'sku' => 'BV-PL', 'category' => 'service', 'unit_cost' => 450, 'unit_price' => 1200, 'stock_qty' => 999],
            ['name' => 'Keg Fill Half-Barrel', 'sku' => 'BV-KEG', 'category' => 'service', 'unit_cost' => 55, 'unit_price' => 145, 'stock_qty' => 999],
            ['name' => 'Tasting Event Half-Day', 'sku' => 'BV-TASTE', 'category' => 'service', 'unit_cost' => 180, 'unit_price' => 480, 'stock_qty' => 999],
            ['name' => 'Aluminum Can Blank Pallet', 'sku' => 'SUP-CAN', 'category' => 'supplies', 'unit_cost' => 320, 'unit_price' => 0, 'stock_qty' => 12],
            ['name' => 'Hop Blend Credit', 'sku' => 'SUP-HOP', 'category' => 'supplies', 'unit_cost' => 85, 'unit_price' => 0, 'stock_qty' => 40],
            ['name' => 'Cold Trailer Slot (day)', 'sku' => 'EQ-COLD', 'category' => 'equipment', 'unit_cost' => 90, 'unit_price' => 175, 'stock_qty' => 4],
            ['name' => 'Wholesale Case — Assorted', 'sku' => 'BV-WH', 'category' => 'product', 'unit_cost' => 16, 'unit_price' => 38, 'stock_qty' => 180],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Maya Ortiz', 'email' => 'maya@example.com', 'phone' => '(503) 555-8101', 'company' => null, 'city' => 'Portland', 'state' => 'OR', 'zip' => '97214', 'address' => '1100 SE Morrison St'],
            ['name' => 'Theo Blake', 'email' => 'theo@willamettegrocers.example', 'phone' => '(503) 555-8110', 'company' => 'Willamette Grocers', 'city' => 'Beaverton', 'state' => 'OR', 'zip' => '97005', 'address' => '3200 SW Cedar Hills'],
            ['name' => 'Priya Shah', 'email' => 'ops@eastsidebars.org', 'phone' => '(503) 555-8199', 'company' => 'Eastside Bar Collective', 'city' => 'Portland', 'state' => 'OR', 'zip' => '97232', 'address' => '800 NE Broadway'],
            ['name' => 'Cole Anders', 'email' => 'cole.anders@example.com', 'phone' => '(503) 555-8188', 'company' => null, 'city' => 'Gresham', 'state' => 'OR', 'zip' => '97030', 'address' => '400 NE Division'],
            ['name' => 'Lena Wu', 'email' => 'lena@vancouverpours.example', 'phone' => '(360) 555-8177', 'company' => 'Vancouver Pours', 'city' => 'Vancouver', 'state' => 'WA', 'zip' => '98660', 'address' => '210 W Evergreen'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'RTD can run — Ortiz cafe pack', 'service_type' => 'rtd', 'status' => 'scheduled', 'sq_ft' => 48, 'quoted_amount' => 2016],
            ['customer' => 1, 'title' => 'Private label — Willamette Grocers', 'service_type' => 'private', 'status' => 'in_progress', 'sq_ft' => 1, 'quoted_amount' => 1200],
            ['customer' => 2, 'title' => 'Keg program — Eastside bars', 'service_type' => 'keg', 'status' => 'quoted', 'sq_ft' => 20, 'quoted_amount' => 2900],
            ['customer' => 3, 'title' => 'Wholesale fulfill — Anders shop', 'service_type' => 'wholesale', 'status' => 'completed', 'sq_ft' => 30, 'quoted_amount' => 1140, 'final_amount' => 1140],
            ['customer' => 4, 'title' => 'Co-pack day — Vancouver Pours', 'service_type' => 'co_pack', 'status' => 'invoiced', 'sq_ft' => 1, 'quoted_amount' => 1850, 'final_amount' => 1850],
        ];

        $projectModels = [];
        foreach ($projects as $i => $p) {
            $customer = $customers[$p['customer']];
            $projectModels[] = Project::query()->updateOrCreate(
                ['job_number' => 'JOB-26'.str_pad((string) ($i + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $customer->id,
                    'title' => $p['title'],
                    'service_type' => $p['service_type'],
                    'status' => $p['status'],
                    'sq_ft' => $p['sq_ft'],
                    'quoted_amount' => $p['quoted_amount'],
                    'final_amount' => $p['final_amount'] ?? null,
                    'start_date' => now()->subDays(10 - $i)->toDateString(),
                    'site_address' => trim(($customer->address ?? '').', '.$customer->city.', '.$customer->state),
                    'notes' => 'Seeded demo job for Amberline ERP.',
                ]
            );
        }

        foreach ([0, 1, 3, 4] as $idx) {
            $project = $projectModels[$idx];
            $invoice = Invoice::query()->updateOrCreate(
                ['invoice_number' => 'INV-26'.str_pad((string) ($idx + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $project->customer_id,
                    'project_id' => $project->id,
                    'issue_date' => now()->subDays(8 - $idx)->toDateString(),
                    'due_date' => now()->addDays(14)->toDateString(),
                    'subtotal' => $project->final_amount ?? $project->quoted_amount,
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (0.00/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+0.00/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+0.00/100), 2) : 0,
                    'status' => in_array($project->status, ['completed', 'invoiced'], true) ? 'paid' : 'sent',
                ]
            );

            if ($invoice->status === 'paid') {
                Payment::query()->updateOrCreate(
                    ['reference' => 'PMT-'.$invoice->invoice_number],
                    [
                        'invoice_id' => $invoice->id,
                        'amount' => $invoice->total,
                        'paid_at' => now()->subDays(3)->toDateString(),
                        'method' => 'card',
                        'notes' => 'Demo payment',
                    ]
                );
            }
        }

        Appointment::query()->updateOrCreate(
            ['title' => 'Can-line intake — Maya Ortiz'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'intake',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Private label review — Willamette'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'review',
                'starts_at' => now()->addDays(2)->setTime(13, 0),
                'ends_at' => now()->addDays(2)->setTime(14, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Lot Codes Belong on Every Pallet Manifest',
                'excerpt' => 'Retailers deserve dated cans.',
                'cover' => 'https://images.unsplash.com/photo-1608270586620-248524c67de9?auto=format&fit=crop&w=1200&q=80',
                'body' => "Amberline maps batch codes and ship windows before RTDs leave the dock.",
            ],
            [
                'title' => 'Private Labels Need Art and COA on One File',
                'excerpt' => 'Proofs without recipes stall shelves.',
                'cover' => 'https://images.unsplash.com/photo-1551538827-9c037cb4f32a?auto=format&fit=crop&w=1200&q=80',
                'body' => "We keep label art, ingredient lots, and case packs on the same job record.",
            ],
            [
                'title' => 'Keg Deposits Are Ops, Not Afterthoughts',
                'excerpt' => 'Track returns with fills.',
                'cover' => 'https://images.unsplash.com/photo-1566633806327-68e152aaf26d?auto=format&fit=crop&w=1200&q=80',
                'body' => "Deposit logs and fill schedules keep on-premise accounts rotating cleanly.",
            ],
        ];
        foreach ($posts as $post) {
            Post::query()->updateOrCreate(
                ['slug' => Str::slug($post['title'])],
                [
                    'title' => $post['title'],
                    'excerpt' => $post['excerpt'],
                    'body' => $post['body'],
                    'cover_image' => $post['cover'],
                    'is_published' => true,
                    'published_at' => now()->subDays(random_int(2, 20)),
                ]
            );
        }

        $articles = [
            ['category' => 'issues', 'title' => 'Cans arriving without lot stickers', 'body' => "1. Pause the pallet.
2. Match batch records.
3. Reprint stickers.
4. Update the manifest."],
            ['category' => 'issues', 'title' => 'Private-label art mismatch on line', 'body' => "Confirm approved proof version, hold the run, and reissue plates before filling."],
            ['category' => 'guides', 'title' => 'Prep for an RTD can-line slot', 'body' => "1. Lock recipe.
2. Confirm blank inventory.
3. Share label PDF.
4. Book cold storage."],
            ['category' => 'guides', 'title' => 'From brew day to wholesale invoice', 'body' => "Brew.
QC.
Can.
Lot.
Pick.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add customers.
2. Create production runs.
3. Schedule can-line slots.
4. Track cans and hops.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: runs, inventory, invoices, scheduling.
Staff: line updates and appointment status."],
            ['category' => 'troubleshoot', 'title' => 'Can blanks show zero mid-run', 'body' => "Check open jobs holding pallets. Release unused blanks. Reorder under threshold."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Demo mode is expected without API keys. Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache."],
        ];
        foreach ($articles as $article) {
            KnowledgeArticle::query()->updateOrCreate(
                ['slug' => Str::slug($article['title'])],
                [
                    'title' => $article['title'],
                    'category' => $article['category'],
                    'body' => $article['body'],
                    'is_published' => true,
                ]
            );
        }

        $this->call(BusinessOpsSeeder::class);
    }
}
