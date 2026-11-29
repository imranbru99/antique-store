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
                'phone' => '(828) 555-0311',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@gildedoakantiques.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(828) 555-0311',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'floor@gildedoakantiques.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(828) 555-0311',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Gilded Oak Antiques',
            'company_phone' => '(828) 555-0311',
            'company_email' => 'hello@gildedoakantiques.example',
            'whatsapp' => '18285550311',
            'service_area' => 'Asheville, Weaverville, Black Mountain, Hendersonville & western NC',
            'tax_rate' => '7.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Estate Walkthrough Fee', 'sku' => 'ANT-WALK', 'category' => 'service', 'unit_cost' => 75, 'unit_price' => 150, 'stock_qty' => 999],
            ['name' => 'Delivery — Local Zone A', 'sku' => 'ANT-DEL-A', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 95, 'stock_qty' => 999],
            ['name' => 'Mid-century Sideboard (demo)', 'sku' => 'LOT-SB-01', 'category' => 'inventory', 'unit_cost' => 420, 'unit_price' => 1850, 'stock_qty' => 1],
            ['name' => 'Sterling Flatware Set (demo)', 'sku' => 'LOT-SV-12', 'category' => 'inventory', 'unit_cost' => 180, 'unit_price' => 640, 'stock_qty' => 2],
            ['name' => 'Oak Dining Table (demo)', 'sku' => 'LOT-TBL-04', 'category' => 'inventory', 'unit_cost' => 310, 'unit_price' => 1200, 'stock_qty' => 1],
            ['name' => 'Polish & Wax Kit', 'sku' => 'SUP-POLISH', 'category' => 'supplies', 'unit_cost' => 8, 'unit_price' => 24, 'stock_qty' => 40],
            ['name' => 'Sourcing Retainer Day', 'sku' => 'ANT-SRC', 'category' => 'service', 'unit_cost' => 120, 'unit_price' => 350, 'stock_qty' => 999],
            ['name' => 'Restoration Referral Credit', 'sku' => 'ANT-REST', 'category' => 'service', 'unit_cost' => 50, 'unit_price' => 0, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Helena Brooks', 'email' => 'helena@brookshouse.example', 'phone' => '(828) 555-3401', 'company' => 'Brooks House Estate', 'city' => 'Asheville', 'state' => 'NC', 'zip' => '28801', 'address' => '12 Chestnut St'],
            ['name' => 'Marcus Quinn', 'email' => 'marcus.quinn@example.com', 'phone' => '(828) 555-3410', 'company' => null, 'city' => 'Weaverville', 'state' => 'NC', 'zip' => '28787', 'address' => '88 Main St'],
            ['name' => 'Nina Patel', 'email' => 'nina@blackmtninn.example', 'phone' => '(828) 555-3499', 'company' => 'Black Mountain Inn', 'city' => 'Black Mountain', 'state' => 'NC', 'zip' => '28711', 'address' => '100 Sutton Ave'],
            ['name' => 'Theo Rivera', 'email' => 'theo.rivera@example.com', 'phone' => '(828) 555-3188', 'company' => null, 'city' => 'Asheville', 'state' => 'NC', 'zip' => '28803', 'address' => '40 Biltmore Ave'],
            ['name' => 'Claire Wong', 'email' => 'claire@hendersonvilledesign.example', 'phone' => '(828) 555-3177', 'company' => 'HV Design Co', 'city' => 'Hendersonville', 'state' => 'NC', 'zip' => '28792', 'address' => '220 Main St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Estate buyout — Brooks House', 'service_type' => 'estate', 'status' => 'scheduled', 'sq_ft' => 48, 'quoted_amount' => 9200],
            ['customer' => 1, 'title' => 'Sideboard hold — Quinn', 'service_type' => 'furniture', 'status' => 'in_progress', 'sq_ft' => 1, 'quoted_amount' => 1850],
            ['customer' => 2, 'title' => 'Silver lot — Black Mountain Inn', 'service_type' => 'silver', 'status' => 'quoted', 'sq_ft' => 3, 'quoted_amount' => 2100],
            ['customer' => 3, 'title' => 'Delivery — Rivera dining set', 'service_type' => 'delivery', 'status' => 'completed', 'sq_ft' => 4, 'quoted_amount' => 380, 'final_amount' => 370],
            ['customer' => 4, 'title' => 'Sourcing — HV Design Co', 'service_type' => 'sourcing', 'status' => 'invoiced', 'sq_ft' => 6, 'quoted_amount' => 2400, 'final_amount' => 2400],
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
                    'notes' => 'Seeded demo job for Gilded Oak ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (7.00/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+7.00/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+7.00/100), 2) : 0,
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
            ['title' => 'Estate walkthrough — Brooks'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'consult',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(12, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Delivery window — Rivera'],
            [
                'customer_id' => $customers[3]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'delivery',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(16, 0),
                'status' => 'confirmed',
                'location' => $customers[3]->address,
            ]
        );

        $posts = [
            [
                'title' => 'How We Photograph Lots Before They Hit the Floor',
                'excerpt' => 'Condition notes beat memory.',
                'cover' => 'https://images.unsplash.com/photo-1513519245088-0e12902e35a6?auto=format&fit=crop&w=1200&q=80',
                'body' => "Gilded Oak attaches intake photos to every SKU so holds and invoices match what clients saw.",
            ],
            [
                'title' => 'Estate Buyouts Without Mystery Payouts',
                'excerpt' => 'Written lots first.',
                'cover' => 'https://images.unsplash.com/photo-1493663284031-b7e3aefcae8e?auto=format&fit=crop&w=1200&q=80',
                'body' => "Walkthroughs produce lot lists and hold windows before haul-away day.",
            ],
            [
                'title' => 'When Restoration Is Worth the Wait',
                'excerpt' => 'Referral partners with dates.',
                'cover' => 'https://images.unsplash.com/photo-1586023492125-27b2c045efd7?auto=format&fit=crop&w=1200&q=80',
                'body' => "We store work orders on the lot so finish timelines are not verbal folklore.",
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
            ['category' => 'issues', 'title' => 'Hold expired while buyer traveled', 'body' => "1. Check hold end date on the lot.
2. Confirm deposit status.
3. Reoffer or extend per written policy.
4. Note the decision on the order."],
            ['category' => 'issues', 'title' => 'Delivery scratched a finish', 'body' => "Document photos, open a claim note, and schedule touch-up with the restoration partner on file."],
            ['category' => 'guides', 'title' => 'Preparing for an estate walkthrough', 'body' => "1. Unlock all rooms.
2. List items you want to keep.
3. Share parking notes.
4. Confirm decision-maker on site."],
            ['category' => 'guides', 'title' => 'From showroom hold to delivery', 'body' => "Reserve lot.
Deposit.
Confirm address.
Schedule crew.
Invoice balance.
Delivery photos."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add clients.
2. Create a lot or order.
3. Schedule walkthroughs.
4. Track inventory SKUs.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: lots, inventory, invoices, scheduling.
Staff: floor holds and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Inventory shows sold but piece is on floor', 'body' => "Close the order, adjust stock, and reconcile the SKU status after weekly recount."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache."],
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
