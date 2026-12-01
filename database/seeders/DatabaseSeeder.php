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
                'phone' => '(206) 555-4201',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@nestwellnursery.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(206) 555-4201',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'director@nestwellnursery.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(206) 555-4201',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Nestwell Nursery',
            'company_phone' => '(206) 555-4201',
            'company_email' => 'hello@nestwellnursery.example',
            'whatsapp' => '12065554201',
            'service_area' => 'Seattle, Bellevue, Kirkland, Shoreline & King County',
            'tax_rate' => '0.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Nursery Tour', 'sku' => 'NWN-TOUR', 'category' => 'service', 'unit_cost' => 20, 'unit_price' => 0, 'stock_qty' => 999],
            ['name' => 'Infant-Toddler Annual Enrollment', 'sku' => 'NWN-ENR', 'category' => 'service', 'unit_cost' => 90, 'unit_price' => 14200, 'stock_qty' => 999],
            ['name' => 'Infant Room Care (month)', 'sku' => 'NWN-INF', 'category' => 'service', 'unit_cost' => 50, 'unit_price' => 0, 'stock_qty' => 999],
            ['name' => 'Toddler Studio (month)', 'sku' => 'NWN-TOD', 'category' => 'service', 'unit_cost' => 45, 'unit_price' => 0, 'stock_qty' => 999],
            ['name' => 'Parent Lounge Briefing', 'sku' => 'NWN-BRF', 'category' => 'service', 'unit_cost' => 15, 'unit_price' => 0, 'stock_qty' => 999],
            ['name' => 'Extended Day Add-On (month)', 'sku' => 'NWN-EXT', 'category' => 'service', 'unit_cost' => 55, 'unit_price' => 420, 'stock_qty' => 999],
            ['name' => 'Diaper & Wipe Pantry Pack', 'sku' => 'NWN-DIAP', 'category' => 'supplies', 'unit_cost' => 20, 'unit_price' => 0, 'stock_qty' => 80],
            ['name' => 'Infant Nap Linen Kit', 'sku' => 'NWN-NAP', 'category' => 'supplies', 'unit_cost' => 15, 'unit_price' => 0, 'stock_qty' => 55],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Mia Thornton', 'email' => 'mia.thornton@example.com', 'phone' => '(206) 555-8201', 'company' => null, 'city' => 'Seattle', 'state' => 'WA', 'zip' => '98119', 'address' => '1200 Queen Anne Ave N'],
            ['name' => 'Queen Anne Families Co-op', 'email' => 'coop@queenannefam.example', 'phone' => '(206) 555-8210', 'company' => 'Queen Anne Families Co-op', 'city' => 'Seattle', 'state' => 'WA', 'zip' => '98109', 'address' => '800 Mercer St'],
            ['name' => 'David Cho', 'email' => 'david.cho@example.com', 'phone' => '(206) 555-8299', 'company' => null, 'city' => 'Bellevue', 'state' => 'WA', 'zip' => '98004', 'address' => '400 108th Ave NE'],
            ['name' => 'Sarah Mendez', 'email' => 'sarah.m@example.com', 'phone' => '(206) 555-8188', 'company' => null, 'city' => 'Kirkland', 'state' => 'WA', 'zip' => '98033', 'address' => '500 Central Way'],
            ['name' => 'King County Infant Network', 'email' => 'network@kcinfant.example', 'phone' => '(206) 555-8177', 'company' => 'King County Infant Network', 'city' => 'Shoreline', 'state' => 'WA', 'zip' => '98155', 'address' => '2500 NE 195th St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Infant enrollment — Thornton', 'service_type' => 'enroll', 'status' => 'scheduled', 'sq_ft' => 1, 'quoted_amount' => 14200],
            ['customer' => 1, 'title' => 'Toddler studio — Queen Anne Co-op', 'service_type' => 'toddler', 'status' => 'in_progress', 'sq_ft' => 18, 'quoted_amount' => 0],
            ['customer' => 2, 'title' => 'Extended day — Cho', 'service_type' => 'extended', 'status' => 'quoted', 'sq_ft' => 6, 'quoted_amount' => 2520],
            ['customer' => 3, 'title' => 'Parent briefing — Mendez', 'service_type' => 'briefing', 'status' => 'completed', 'sq_ft' => 1, 'quoted_amount' => 0, 'final_amount' => 0],
            ['customer' => 4, 'title' => 'Room ratio audit — Infant Network', 'service_type' => 'infant', 'status' => 'invoiced', 'sq_ft' => 12, 'quoted_amount' => 0, 'final_amount' => 0],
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
                    'notes' => 'Seeded demo job for Nestwell ERP.',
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
            ['title' => 'Nursery tour — Mia Thornton'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'tour',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Parent briefing — Sarah Mendez'],
            [
                'customer_id' => $customers[3]->id,
                'project_id' => $projectModels[3]->id,
                'type' => 'briefing',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[3]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Infant Logs Should Land Before Pickup',
                'excerpt' => 'Parents need context, not surprises at the door.',
                'cover' => 'https://images.unsplash.com/photo-1588072432836-e10032774350?auto=format&fit=crop&w=1200&q=80',
                'body' => "Nestwell posts feed and nap notes to the portal so Seattle caregivers start evenings informed.",
            ],
            [
                'title' => 'Toddler Studios Need Material Plans',
                'excerpt' => 'Random bins stall language goals.',
                'cover' => 'https://images.unsplash.com/photo-1577896854776-1c14d1b15f0b?auto=format&fit=crop&w=1200&q=80',
                'body' => "Weekly studio boards tie materials to vocabulary targets logged on the child record.",
            ],
            [
                'title' => 'Extended Day Fees on the Same Invoice',
                'excerpt' => 'Add-ons belong on the account parents already pay.',
                'cover' => 'https://images.unsplash.com/photo-1427504497887-31862cef1f4a?auto=format&fit=crop&w=1200&q=80',
                'body' => "ERP statements separate core tuition and extended day with clear monthly lines.",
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
            ['category' => 'issues', 'title' => 'Infant missed nap window', 'body' => "1. Review sleep log with room lead.
2. Adjust quiet corner routine.
3. Message guardian with plan.
4. Log on child record."],
            ['category' => 'issues', 'title' => 'Unauthorized pickup at toddler studio', 'body' => "Verify ID against portal list; call guardian; document incident on record."],
            ['category' => 'guides', 'title' => 'First two weeks in infant room', 'body' => "1. Confirm feeding plan.
2. Set authorized pickups.
3. Review daily log alerts.
4. Pack nap linen kit."],
            ['category' => 'guides', 'title' => 'From tour to first day', 'body' => "Tour.
Application.
Room offer.
Deposit.
Briefing.
First day."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add children and guardians.
2. Open enrollment cohorts.
3. Schedule tours and visits.
4. Track supply inventory.
5. Invoice tuition and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: admissions, cohorts, inventory, invoices.
Staff: classroom notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Diaper pantry pack shows zero stock', 'body' => "Recount kits. Check pending enrollment holds. Adjust stock and re-link SKUs."],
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
    }
}
