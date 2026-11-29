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
                'phone' => '(617) 555-0994',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@gaplanetravel.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(617) 555-0994',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'desk@gaplanetravel.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(617) 555-0994',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Gaplane Travel Organizer',
            'company_phone' => '(617) 555-0994',
            'company_email' => 'hello@gaplanetravel.example',
            'whatsapp' => '16175550994',
            'service_area' => 'Boston, Cambridge, Somerville & Greater Boston',
            'tax_rate' => '6.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Gap-Year Brief', 'sku' => 'GP-BRIEF', 'category' => 'service', 'unit_cost' => 75, 'unit_price' => 225, 'stock_qty' => 999],
            ['name' => 'Program Match Desk', 'sku' => 'GP-MATCH', 'category' => 'service', 'unit_cost' => 90, 'unit_price' => 480, 'stock_qty' => 999],
            ['name' => 'Safety-Aware Itinerary', 'sku' => 'GP-ITIN', 'category' => 'service', 'unit_cost' => 100, 'unit_price' => 560, 'stock_qty' => 999],
            ['name' => 'Volunteer & Study Add-On', 'sku' => 'GP-VOL', 'category' => 'service', 'unit_cost' => 55, 'unit_price' => 265, 'stock_qty' => 999],
            ['name' => 'Family Check-In Plan', 'sku' => 'GP-CHECK', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 145, 'stock_qty' => 999],
            ['name' => 'Safety Kit Credit', 'sku' => 'GP-SAFE', 'category' => 'supplies', 'unit_cost' => 45, 'unit_price' => 0, 'stock_qty' => 36],
            ['name' => 'Travel Insurance Desk Fee', 'sku' => 'GP-INS', 'category' => 'service', 'unit_cost' => 22, 'unit_price' => 130, 'stock_qty' => 999],
            ['name' => 'Trip-Week Support Day', 'sku' => 'GP-SUP', 'category' => 'service', 'unit_cost' => 24, 'unit_price' => 90, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Maya Ortiz', 'email' => 'maya@example.com', 'phone' => '(617) 555-3301', 'company' => null, 'city' => 'Boston', 'state' => 'MA', 'zip' => '02108', 'address' => '1 Beacon St'],
            ['name' => 'Jonah Blake', 'email' => 'jonah@cambridgegap.example', 'phone' => '(617) 555-3310', 'company' => 'Cambridge Gap Year Club', 'city' => 'Cambridge', 'state' => 'MA', 'zip' => '02139', 'address' => '100 Mass Ave'],
            ['name' => 'Priya Singh', 'email' => 'ops@somervilleyear.example', 'phone' => '(617) 555-3399', 'company' => 'Somerville Year Abroad Net', 'city' => 'Somerville', 'state' => 'MA', 'zip' => '02143', 'address' => '50 Holland St'],
            ['name' => 'Eli Navarro', 'email' => 'eli.navarro@example.com', 'phone' => '(617) 555-3188', 'company' => null, 'city' => 'Boston', 'state' => 'MA', 'zip' => '02116', 'address' => '200 Boylston St'],
            ['name' => 'Grace Kim', 'email' => 'grace@greaterbostongap.example', 'phone' => '(617) 555-3177', 'company' => 'Greater Boston Gap League', 'city' => 'Boston', 'state' => 'MA', 'zip' => '02210', 'address' => '1 Seaport Ln'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Brief - Ortiz', 'service_type' => 'brief', 'status' => 'scheduled', 'sq_ft' => 180, 'quoted_amount' => 225],
            ['customer' => 1, 'title' => 'Match desk - Cambridge Gap', 'service_type' => 'match', 'status' => 'in_progress', 'sq_ft' => 200, 'quoted_amount' => 480],
            ['customer' => 2, 'title' => 'Itinerary - Somerville Year', 'service_type' => 'itinerary', 'status' => 'quoted', 'sq_ft' => 160, 'quoted_amount' => 560],
            ['customer' => 3, 'title' => 'Volunteer add-on - Navarro', 'service_type' => 'volunteer', 'status' => 'completed', 'sq_ft' => 90, 'quoted_amount' => 265, 'final_amount' => 265],
            ['customer' => 4, 'title' => 'Check-in plan - Greater Boston Gap', 'service_type' => 'checkin', 'status' => 'invoiced', 'sq_ft' => 365, 'quoted_amount' => 145, 'final_amount' => 145],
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
                    'notes' => 'Seeded demo job for Gaplane ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (6.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+6.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+6.25/100), 2) : 0,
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
            ['title' => 'Brief - Ortiz'],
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
            ['title' => 'Match desk - Cambridge Gap'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'match',
                'starts_at' => now()->addDays(2)->setTime(15, 0),
                'ends_at' => now()->addDays(2)->setTime(16, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Gap-Year Briefs Need Application Windows on Day One',
                'excerpt' => 'A vague wishlist creates remakes.',
                'cover' => 'https://images.unsplash.com/photo-1519904981063-b0cf448d479e?auto=format&fit=crop&w=1200&q=80',
                'body' => "Gaplane keeps program shortlists and safety notes on one Boston board.",
            ],
            [
                'title' => 'Program Matches Fail Without Visa Deadlines',
                'excerpt' => 'A brochure is not an application plan.',
                'cover' => 'https://images.unsplash.com/photo-1551836026-d5cc7bd012ea?auto=format&fit=crop&w=1200&q=80',
                'body' => "Match jobs attach calendars before deposits.",
            ],
            [
                'title' => 'Family Check-Ins Need Escalation Notes',
                'excerpt' => 'Group chats lose urgency.',
                'cover' => 'https://images.unsplash.com/photo-1470229722913-7c0e2dfb8e87?auto=format&fit=crop&w=1200&q=80',
                'body' => "Check-in jobs publish cadence and contacts.",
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
            ['category' => 'issues', 'title' => 'Program deposit due before visa checklist ready', 'body' => "Open the match desk, attach visa steps, and hold the deposit."],
            ['category' => 'issues', 'title' => 'Family check-in cadence missing after departure', 'body' => "Pull the check-in plan, republish schedule, then confirm contacts."],
            ['category' => 'guides', 'title' => 'First gap-year brief checklist', 'body' => "1. List goals and risk comfort.
2. Note budget band.
3. Share program preferences.
4. Flag family check-in needs."],
            ['category' => 'guides', 'title' => 'From brief to return semester', 'body' => "Brief.
Program match.
Itinerary.
Add-ons.
Check-ins.
Trip-week support.
Invoice close."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add families.
2. Create gap-year trips.
3. Schedule briefs.
4. Track safety kits.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: trips, inventory, invoices, scheduling.
Staff: booking status and traveler updates."],
            ['category' => 'troubleshoot', 'title' => 'Safety kit inventory shows zero mid-summer', 'body' => "Reconcile issued kits against open trips, restock, and pause add-ons until counts match."],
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
