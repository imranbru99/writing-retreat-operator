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
                'phone' => '(802) 555-4502',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@folioridge.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(802) 555-4502',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'trips@folioridge.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(802) 555-4502',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Folioridge Manuscript Retreats',
            'company_phone' => '(802) 555-4502',
            'company_email' => 'hello@folioridge.example',
            'whatsapp' => '18025554502',
            'service_area' => 'Burlington, Vermont & U.S. writing retreat corridors',
            'tax_rate' => '6.0',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Intake Brief', 'sku' => 'FR-BRIEF', 'category' => 'service', 'unit_cost' => 16, 'unit_price' => 420, 'stock_qty' => 999],
            ['name' => 'Mentor Match Desk', 'sku' => 'FR-MENTOR', 'category' => 'service', 'unit_cost' => 12, 'unit_price' => 780, 'stock_qty' => 999],
            ['name' => 'Retreat Itinerary', 'sku' => 'FR-RET', 'category' => 'service', 'unit_cost' => 20, 'unit_price' => 310, 'stock_qty' => 999],
            ['name' => 'Kit Packet Routing', 'sku' => 'FR-KIT', 'category' => 'service', 'unit_cost' => 28, 'unit_price' => 125, 'stock_qty' => 999],
            ['name' => 'Manuscript Lodging Desk', 'sku' => 'FR-LODGE', 'category' => 'service', 'unit_cost' => 14, 'unit_price' => 240, 'stock_qty' => 999],
            ['name' => 'Writer Care Pack', 'sku' => 'FR-PACK', 'category' => 'supplies', 'unit_cost' => 40, 'unit_price' => 0, 'stock_qty' => 28],
            ['name' => 'Private Mentor Add-On', 'sku' => 'FR-PRIV', 'category' => 'service', 'unit_cost' => 8, 'unit_price' => 360, 'stock_qty' => 999],
            ['name' => 'Travel-Week Support Day', 'sku' => 'FR-SUP', 'category' => 'service', 'unit_cost' => 10, 'unit_price' => 165, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Nora Hale', 'email' => 'nora@example.com', 'phone' => '(802) 555-4602', 'company' => null, 'city' => 'Burlington', 'state' => 'VT', 'zip' => '05401', 'address' => '180 Battery St'],
            ['name' => 'Evan Brooks', 'email' => 'evan@lakecity.example', 'phone' => '(802) 555-4611', 'company' => 'Lake City Collective', 'city' => 'Burlington', 'state' => 'VT', 'zip' => '05401', 'address' => '100 Church St'],
            ['name' => 'Maya Quinn', 'email' => 'ops@montpelierserve.example', 'phone' => '(802) 555-4698', 'company' => 'Montpelier Serve Collective', 'city' => 'Montpelier', 'state' => 'VT', 'zip' => '05602', 'address' => '200 State St'],
            ['name' => 'Theo Park', 'email' => 'theo.park@example.com', 'phone' => '(802) 555-4587', 'company' => null, 'city' => 'Middlebury', 'state' => 'VT', 'zip' => '05753', 'address' => '222 Main St'],
            ['name' => 'Avery Ng', 'email' => 'avery@folioridgenet.example', 'phone' => '(802) 555-4576', 'company' => 'Folioridge Network', 'city' => 'South Burlington', 'state' => 'VT', 'zip' => '05403', 'address' => '300 Dorset St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Brief - Hale', 'service_type' => 'brief', 'status' => 'scheduled', 'sq_ft' => 5, 'quoted_amount' => 420],
            ['customer' => 1, 'title' => 'Mentor - Lake City', 'service_type' => 'mentor', 'status' => 'in_progress', 'sq_ft' => 8, 'quoted_amount' => 780],
            ['customer' => 2, 'title' => 'Retreat - Montpelier Serve', 'service_type' => 'retreat', 'status' => 'quoted', 'sq_ft' => 4, 'quoted_amount' => 310],
            ['customer' => 3, 'title' => 'Kit - Park', 'service_type' => 'kit', 'status' => 'completed', 'sq_ft' => 2, 'quoted_amount' => 125, 'final_amount' => 125],
            ['customer' => 4, 'title' => 'Lodging - Folioridge Net', 'service_type' => 'lodging', 'status' => 'invoiced', 'sq_ft' => 3, 'quoted_amount' => 240, 'final_amount' => 240],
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
                    'notes' => 'Seeded demo job for Folioridge ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (6.0/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+6.0/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+6.0/100), 2) : 0,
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
            ['title' => 'Brief - Hale'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'brief',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Mentor - Lake City'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'mentor',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Intake Briefs Need Mentor Windows on Day One',
                'excerpt' => 'A vague mentor list creates remakes.',
                'cover' => 'https://images.unsplash.com/photo-1542744171-b091642fac0d?auto=format&fit=crop&w=1200&q=80',
                'body' => "Folioridge keeps pages holds and kit counts on one Burlington board.",
            ],
            [
                'title' => 'Retreat Itineraries Fail Without Schedule Backups',
                'excerpt' => 'A pin alone is not a writing retreat plan.',
                'cover' => 'https://images.unsplash.com/photo-1497366811353-6870744d04b2?auto=format&fit=crop&w=1200&q=80',
                'body' => "Retreat jobs attach pages notes before tickets lock.",
            ],
            [
                'title' => 'Kit Packets Need Inventory Credits',
                'excerpt' => 'Group chats lose notebook counts.',
                'cover' => 'https://images.unsplash.com/photo-1517048676732-d65fc01fced5?auto=format&fit=crop&w=1200&q=80',
                'body' => "Kit jobs publish credits per retreat.",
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
            ['category' => 'issues', 'title' => 'Mentor cancelled after retreat days locked', 'body' => "Open the mentor desk, hold retreat days, then update the trip with alternate editors."],
            ['category' => 'issues', 'title' => 'Kit packet short mid-retreat', 'body' => "Pull the kit board, reissue packet notes, then confirm with the lodge desk."],
            ['category' => 'guides', 'title' => 'First writing retreat intake checklist', 'body' => "1. List genre and draft stage.
2. Note mentor preferences.
3. Share pages windows.
4. Flag kit budget band."],
            ['category' => 'guides', 'title' => 'From intake to last pages close', 'body' => "Intake.
Mentor match.
Retreat itinerary.
Kit packet.
Manuscript lodging.
Travel-week support.
Invoice close."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add writers.
2. Create manuscript retreats.
3. Schedule intakes.
4. Track care packs.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: trips, inventory, invoices, scheduling.
Staff: booking status and guest updates."],
            ['category' => 'troubleshoot', 'title' => 'Kit inventory shows zero mid-trip', 'body' => "Reconcile issued packs against open trips, restock, and pause add-ons until counts match."],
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
    }
}
