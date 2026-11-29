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
                'phone' => '(515) 555-0172',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@boltgrove.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(515) 555-0172',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'yard@boltgrove.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(515) 555-0172',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Boltgrove Hardware',
            'company_phone' => '(515) 555-0172',
            'company_email' => 'hello@boltgrove.example',
            'whatsapp' => '15155550172',
            'service_area' => 'Des Moines, Ankeny, West Des Moines & Polk County',
            'tax_rate' => '7.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Fastener Assortment Bin', 'sku' => 'HW-FAST', 'category' => 'supplies', 'unit_cost' => 12, 'unit_price' => 0, 'stock_qty' => 200],
            ['name' => 'Paint Gallon Tint', 'sku' => 'HW-PNT', 'category' => 'supplies', 'unit_cost' => 22, 'unit_price' => 48, 'stock_qty' => 80],
            ['name' => 'Tool Rental Day', 'sku' => 'HW-RENT', 'category' => 'equipment', 'unit_cost' => 25, 'unit_price' => 65, 'stock_qty' => 30],
            ['name' => 'Will-Call Staging Fee', 'sku' => 'HW-WC', 'category' => 'service', 'unit_cost' => 5, 'unit_price' => 15, 'stock_qty' => 999],
            ['name' => 'Special Order Parts Fee', 'sku' => 'HW-SO', 'category' => 'service', 'unit_cost' => 8, 'unit_price' => 18, 'stock_qty' => 999],
            ['name' => 'Key Cut Pair', 'sku' => 'HW-KEY', 'category' => 'service', 'unit_cost' => 2, 'unit_price' => 6, 'stock_qty' => 999],
            ['name' => 'Contractor Charge Account Day', 'sku' => 'HW-ACCT', 'category' => 'service', 'unit_cost' => 0, 'unit_price' => 0, 'stock_qty' => 999],
            ['name' => 'Safety Kit Restock', 'sku' => 'HW-SAFE', 'category' => 'supplies', 'unit_cost' => 18, 'unit_price' => 42, 'stock_qty' => 40],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Dale Mercer', 'email' => 'dale@example.com', 'phone' => '(515) 555-3301', 'company' => null, 'city' => 'Des Moines', 'state' => 'IA', 'zip' => '50309', 'address' => '200 E Grand Ave'],
            ['name' => 'Rita Cho', 'email' => 'rita@prairiebuilds.com', 'phone' => '(515) 555-3310', 'company' => 'Prairie Builds', 'city' => 'Ankeny', 'state' => 'IA', 'zip' => '50023', 'address' => '100 SE Oralabor Rd'],
            ['name' => 'Tom Vargas', 'email' => 'ops@wdmpropmaint.com', 'phone' => '(515) 555-3399', 'company' => 'WDM Prop Maint', 'city' => 'West Des Moines', 'state' => 'IA', 'zip' => '50266', 'address' => '1001 Office Park Rd'],
            ['name' => 'Helen Park', 'email' => 'helen.park@example.com', 'phone' => '(515) 555-3188', 'company' => null, 'city' => 'Des Moines', 'state' => 'IA', 'zip' => '50312', 'address' => '3500 Grand Ave'],
            ['name' => 'Omar Singh', 'email' => 'omar@polkcontractors.org', 'phone' => '(515) 555-3177', 'company' => 'Polk Contractors Coop', 'city' => 'Des Moines', 'state' => 'IA', 'zip' => '50315', 'address' => '4200 SE 14th St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Paint tint — Mercer kitchen', 'service_type' => 'paint', 'status' => 'scheduled', 'sq_ft' => 4, 'quoted_amount' => 192],
            ['customer' => 1, 'title' => 'Will-call — Prairie Builds', 'service_type' => 'willcall', 'status' => 'in_progress', 'sq_ft' => 48, 'quoted_amount' => 860],
            ['customer' => 2, 'title' => 'Tool rental — WDM Prop', 'service_type' => 'rental', 'status' => 'quoted', 'sq_ft' => 3, 'quoted_amount' => 195],
            ['customer' => 3, 'title' => 'Fastener match — Park deck', 'service_type' => 'fastener', 'status' => 'completed', 'sq_ft' => 120, 'quoted_amount' => 84, 'final_amount' => 80],
            ['customer' => 4, 'title' => 'Special order — Polk Coop', 'service_type' => 'special', 'status' => 'invoiced', 'sq_ft' => 12, 'quoted_amount' => 240, 'final_amount' => 240],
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
                    'notes' => 'Seeded demo job for Boltgrove ERP.',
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
            ['title' => 'Will-call pickup — Prairie Builds'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'pickup',
                'starts_at' => now()->addDays(1)->setTime(7, 0),
                'ends_at' => now()->addDays(1)->setTime(8, 0),
                'status' => 'scheduled',
                'location' => $customers[1]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Rental return — WDM Prop'],
            [
                'customer_id' => $customers[2]->id,
                'project_id' => $projectModels[2]->id,
                'type' => 'return',
                'starts_at' => now()->addDays(2)->setTime(16, 0),
                'ends_at' => now()->addDays(2)->setTime(17, 0),
                'status' => 'confirmed',
                'location' => $customers[2]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Bring the Bolt — We Will Match the Bin',
                'excerpt' => 'Samples beat guesses.',
                'cover' => 'https://images.unsplash.com/photo-1581244277943-fe4a9c777189?auto=format&fit=crop&w=1200&q=80',
                'body' => "Boltgrove fastener desks copy length, thread, and coating from what you bring.",
            ],
            [
                'title' => 'Will-Call That Respects Crew Time',
                'excerpt' => 'Staged tickets beat rebuilt carts.',
                'cover' => 'https://images.unsplash.com/photo-1504148455328-c376907d081c?auto=format&fit=crop&w=1200&q=80',
                'body' => "Named job pulls leave the yard faster when supers are on the clock.",
            ],
            [
                'title' => 'Tool Rental Returns Without the Argument',
                'excerpt' => 'Condition notes live on the ticket.',
                'cover' => 'https://images.unsplash.com/photo-1530124566582-a618bc2615dc?auto=format&fit=crop&w=1200&q=80',
                'body' => "We photograph outgoing tools so returns are fair.",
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
            ['category' => 'issues', 'title' => 'Wrong fastener on will-call', 'body' => "1. Hold the ticket.
2. Rematch from sample/spec.
3. Restage correct bins.
4. Update the job note."],
            ['category' => 'issues', 'title' => 'Rental tool late return', 'body' => "Apply late fee per policy, note condition, and free the next reservation."],
            ['category' => 'guides', 'title' => 'Setting up contractor will-call', 'body' => "1. Share job name.
2. Submit pick list.
3. Confirm pickup window.
4. Sign ticket."],
            ['category' => 'guides', 'title' => 'From tint to touch-up', 'body' => "Match.
Tint.
Label formula.
Save on customer.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add customers.
2. Create a ticket/rental.
3. Schedule pickups.
4. Track SKUs and tools.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: tickets, inventory, invoices, rentals.
Staff: floor and will-call updates."],
            ['category' => 'troubleshoot', 'title' => 'Fastener bin shows zero mid-job', 'body' => "Check open will-call holds. Recount after delivery. Reorder common diameters."],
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
