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
                'phone' => '(619) 555-0314',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@sunrail.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(619) 555-0314',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'field@sunrail.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(619) 555-0314',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Sunrail Energy Install',
            'company_phone' => '(619) 555-0314',
            'company_email' => 'hello@sunrail.example',
            'whatsapp' => '16195550314',
            'service_area' => 'San Diego, Chula Vista, Oceanside, Carlsbad & North County',
            'tax_rate' => '7.75',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'PV Module 400W', 'sku' => 'SOL-MOD-400', 'category' => 'modules', 'unit_cost' => 145, 'unit_price' => 280, 'stock_qty' => 120],
            ['name' => 'String Inverter 7.6kW', 'sku' => 'SOL-INV-76', 'category' => 'inverters', 'unit_cost' => 980, 'unit_price' => 1850, 'stock_qty' => 12],
            ['name' => 'Microinverter (unit)', 'sku' => 'SOL-MIC-1', 'category' => 'inverters', 'unit_cost' => 110, 'unit_price' => 220, 'stock_qty' => 80],
            ['name' => 'Battery 10kWh', 'sku' => 'SOL-BAT-10', 'category' => 'storage', 'unit_cost' => 3200, 'unit_price' => 6200, 'stock_qty' => 6],
            ['name' => 'Rail Kit 20ft', 'sku' => 'SOL-RAIL-20', 'category' => 'racking', 'unit_cost' => 55, 'unit_price' => 120, 'stock_qty' => 40],
            ['name' => 'EV Charger 48A', 'sku' => 'SOL-EV-48', 'category' => 'ev', 'unit_cost' => 380, 'unit_price' => 820, 'stock_qty' => 10],
            ['name' => 'Rapid Shutdown Device', 'sku' => 'SOL-RSD-1', 'category' => 'safety', 'unit_cost' => 45, 'unit_price' => 95, 'stock_qty' => 30],
            ['name' => 'Monitoring Gateway', 'sku' => 'SOL-MON-1', 'category' => 'monitor', 'unit_cost' => 90, 'unit_price' => 180, 'stock_qty' => 18],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Lena Ortiz', 'email' => 'lena@coastalhomes.example', 'phone' => '(619) 555-7701', 'company' => 'Coastal Homes Realty', 'city' => 'San Diego', 'state' => 'CA', 'zip' => '92101', 'address' => '600 W Broadway'],
            ['name' => 'Noah Kim', 'email' => 'noah.kim@example.com', 'phone' => '(760) 555-7710', 'company' => null, 'city' => 'Carlsbad', 'state' => 'CA', 'zip' => '92008', 'address' => '2755 Jefferson St'],
            ['name' => 'Aisha Rahman', 'email' => 'aisha@northcountygc.example', 'phone' => '(760) 555-7799', 'company' => 'North County GC', 'city' => 'Oceanside', 'state' => 'CA', 'zip' => '92054', 'address' => '300 N Coast Hwy'],
            ['name' => 'Peter Walsh', 'email' => 'peter.walsh@example.com', 'phone' => '(619) 555-7188', 'company' => null, 'city' => 'Chula Vista', 'state' => 'CA', 'zip' => '91910', 'address' => '276 4th Ave'],
            ['name' => 'Grace Li', 'email' => 'grace@sorrentoops.example', 'phone' => '(858) 555-7177', 'company' => 'Sorrento Ops', 'city' => 'San Diego', 'state' => 'CA', 'zip' => '92121', 'address' => '11025 Roselle St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => '6.4kW rooftop — Coastal Homes listing', 'service_type' => 'rooftop', 'status' => 'scheduled', 'sq_ft' => 6, 'quoted_amount' => 18400],
            ['customer' => 1, 'title' => 'Battery + PV — Kim residence', 'service_type' => 'battery', 'status' => 'in_progress', 'sq_ft' => 10, 'quoted_amount' => 24600],
            ['customer' => 2, 'title' => 'EV circuit — North County GC', 'service_type' => 'ev', 'status' => 'quoted', 'sq_ft' => 1, 'quoted_amount' => 2200],
            ['customer' => 3, 'title' => 'Panel upgrade — Walsh', 'service_type' => 'panel_up', 'status' => 'completed', 'sq_ft' => 1, 'quoted_amount' => 3800, 'final_amount' => 3650],
            ['customer' => 4, 'title' => 'Interconnection closeout — Sorrento Ops', 'service_type' => 'interconnect', 'status' => 'invoiced', 'sq_ft' => 8, 'quoted_amount' => 1200, 'final_amount' => 1200],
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
                    'notes' => 'Seeded demo job for Sunrail ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (7.75/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+7.75/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+7.75/100), 2) : 0,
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
            ['title' => 'Site survey — Coastal Homes'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'survey',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Install day — Kim array'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'install',
                'starts_at' => now()->addDays(2)->setTime(7, 0),
                'ends_at' => now()->addDays(2)->setTime(16, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'What a Solar Site Survey Actually Checks',
                'excerpt' => 'Roof, shade, and service amps.',
                'cover' => 'https://images.unsplash.com/photo-1509391366360-2e959784a276?auto=format&fit=crop&w=1200&q=80',
                'body' => "Sunrail writes findings into the design file before San Diego homeowners see a proposal.",
            ],
            [
                'title' => 'Battery Tie-Ins Without Guesswork',
                'excerpt' => 'Backup loads need a list.',
                'cover' => 'https://images.unsplash.com/photo-1508514177221-188b1cf16e9d?auto=format&fit=crop&w=1200&q=80',
                'body' => "We log critical circuits before commissioning.",
            ],
            [
                'title' => 'Interconnection Is a Timeline, Not a Form',
                'excerpt' => 'PTO has steps.',
                'cover' => 'https://images.unsplash.com/photo-1559302504-64aae6ca6b6f?auto=format&fit=crop&w=1200&q=80',
                'body' => "Permit and utility status live on the job card until approval.",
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
            ['category' => 'issues', 'title' => 'Production below estimate', 'body' => "1. Check monitoring.
2. Inspect soiling/shade.
3. Verify string voltages.
4. Schedule service."],
            ['category' => 'issues', 'title' => 'Interconnection delayed', 'body' => "Confirm AHJ inspection, upload utility docs, update homeowner timeline."],
            ['category' => 'guides', 'title' => 'Homeowner prep for survey day', 'body' => "1. Attic access.
2. Electric panel clear.
3. HOA docs ready.
4. Usage bills available."],
            ['category' => 'guides', 'title' => 'From survey to PTO', 'body' => "Survey.
Design.
Permit.
Install.
Inspection.
Interconnection.
PTO."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add customers.
2. Create an array job.
3. Schedule survey/install.
4. Track modules and inverters.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: jobs, inventory, invoices, scheduling.
Staff: field notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Inventory shows zero rail kits', 'body' => "Restock racking, adjust after count, check open rooftop jobs."],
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
