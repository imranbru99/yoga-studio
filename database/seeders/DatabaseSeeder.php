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
                'phone' => '(512) 555-0241',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@ashgroveyoga.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(512) 555-0241',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'frontdesk@ashgroveyoga.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(512) 555-0241',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Ashgrove Yoga',
            'company_phone' => '(512) 555-0241',
            'company_email' => 'hello@ashgroveyoga.example',
            'whatsapp' => '15125550241',
            'service_area' => 'Austin, South Congress, Zilker, Barton Hills & central Travis County',
            'tax_rate' => '8.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Class Pack (10)', 'sku' => 'YG-PACK-10', 'category' => 'package', 'unit_cost' => 120, 'unit_price' => 180, 'stock_qty' => 50],
            ['name' => 'Unlimited Month', 'sku' => 'YG-MEM-M', 'category' => 'package', 'unit_cost' => 90, 'unit_price' => 149, 'stock_qty' => 999],
            ['name' => 'Private Session', 'sku' => 'YG-PRIV-1', 'category' => 'service', 'unit_cost' => 45, 'unit_price' => 95, 'stock_qty' => 999],
            ['name' => 'Yoga Mat (studio retail)', 'sku' => 'RTL-MAT-1', 'category' => 'retail', 'unit_cost' => 18, 'unit_price' => 48, 'stock_qty' => 40],
            ['name' => 'Block & Strap Kit', 'sku' => 'RTL-PROP-1', 'category' => 'retail', 'unit_cost' => 8, 'unit_price' => 28, 'stock_qty' => 60],
            ['name' => 'Ashgrove Practice Tee', 'sku' => 'RTL-TEE-1', 'category' => 'retail', 'unit_cost' => 9, 'unit_price' => 34, 'stock_qty' => 70],
            ['name' => 'Workshop Ticket', 'sku' => 'YG-WS-1', 'category' => 'service', 'unit_cost' => 25, 'unit_price' => 65, 'stock_qty' => 999],
            ['name' => 'Prenatal Series (6)', 'sku' => 'YG-PRE-6', 'category' => 'package', 'unit_cost' => 80, 'unit_price' => 160, 'stock_qty' => 30],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Elena Vasquez', 'email' => 'elena@southlamar.example', 'phone' => '(512) 555-3301', 'company' => 'South Lamar Collective', 'city' => 'Austin', 'state' => 'TX', 'zip' => '78704', 'address' => '1800 S Lamar'],
            ['name' => 'Jordan Miles', 'email' => 'jordan.miles@example.com', 'phone' => '(512) 555-3310', 'company' => null, 'city' => 'Austin', 'state' => 'TX', 'zip' => '78745', 'address' => '2100 Manchaca Rd'],
            ['name' => 'Priya Shah', 'email' => 'priya@zilkercowork.example', 'phone' => '(512) 555-3399', 'company' => 'Zilker Cowork', 'city' => 'Austin', 'state' => 'TX', 'zip' => '78704', 'address' => '1600 Barton Springs'],
            ['name' => 'Marcus Webb', 'email' => 'marcus.webb@example.com', 'phone' => '(512) 555-3188', 'company' => null, 'city' => 'Austin', 'state' => 'TX', 'zip' => '78703', 'address' => '1500 W 35th St'],
            ['name' => 'Sofia Tran', 'email' => 'sofia@bartonhills.example', 'phone' => '(512) 555-3177', 'company' => 'Barton Hills HOA', 'city' => 'Austin', 'state' => 'TX', 'zip' => '78746', 'address' => '2200 Barton Hills Dr'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Unlimited membership — Vasquez', 'service_type' => 'membership', 'status' => 'scheduled', 'sq_ft' => 30, 'quoted_amount' => 149],
            ['customer' => 1, 'title' => 'Vinyasa pack — Miles', 'service_type' => 'vinyasa', 'status' => 'in_progress', 'sq_ft' => 10, 'quoted_amount' => 180],
            ['customer' => 2, 'title' => 'Prenatal series — Shah', 'service_type' => 'prenatal', 'status' => 'quoted', 'sq_ft' => 6, 'quoted_amount' => 160],
            ['customer' => 3, 'title' => 'Private block — Webb', 'service_type' => 'private', 'status' => 'completed', 'sq_ft' => 4, 'quoted_amount' => 380, 'final_amount' => 370],
            ['customer' => 4, 'title' => 'Workshop — Barton Hills HOA', 'service_type' => 'workshop', 'status' => 'invoiced', 'sq_ft' => 1, 'quoted_amount' => 650, 'final_amount' => 650],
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
                    'notes' => 'Seeded demo job for Ashgrove ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.25/100), 2) : 0,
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
            ['title' => 'Intro class — Vasquez'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'consult',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Prenatal session 2 — Shah'],
            [
                'customer_id' => $customers[2]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'class',
                'starts_at' => now()->addDays(2)->setTime(17, 0),
                'ends_at' => now()->addDays(2)->setTime(18, 0),
                'status' => 'confirmed',
                'location' => $customers[2]->address,
            ]
        );

        $posts = [
            [
                'title' => 'How We Cap Classes Without Ghost Waitlists',
                'excerpt' => 'Capacity is a safety choice, not a marketing number.',
                'cover' => 'https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?auto=format&fit=crop&w=1200&q=80',
                'body' => "Ashgrove publishes room limits and teacher coverage so drop-ins know if a mat is real.",
            ],
            [
                'title' => 'Prenatal Intake: What We Ask Before Day One',
                'excerpt' => 'Clearance notes beat mid-class surprises.',
                'cover' => 'https://images.unsplash.com/photo-1506126613408-eca07ce68773?auto=format&fit=crop&w=1200&q=80',
                'body' => "Every prenatal series starts with a written intake stored on the client file.",
            ],
            [
                'title' => 'Membership Freeze Rules That Actually Stick',
                'excerpt' => 'Vacations and injury freezes need dates.',
                'cover' => 'https://images.unsplash.com/photo-1599901860904-17e6ed7083a0?auto=format&fit=crop&w=1200&q=80',
                'body' => "Freeze windows and renewals live in ERP so front desk is not improvising.",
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
            ['category' => 'issues', 'title' => 'Class pack expired with unused visits', 'body' => "1. Check pack end date on the client file.
2. Confirm attendance logs.
3. Offer a short extension or convert remaining visits per studio policy.
4. Note the decision on the package record."],
            ['category' => 'issues', 'title' => 'Waitlist moved but student no-showed', 'body' => "Mark attendance, release the slot, and apply the no-show rule written on the membership."],
            ['category' => 'guides', 'title' => 'New member first-week checklist', 'body' => "1. Complete intake.
2. Choose pack or membership.
3. Book two classes.
4. Tour prop storage.
5. Save WhatsApp for schedule changes."],
            ['category' => 'guides', 'title' => 'From drop-in to membership', 'body' => "Try two classes.
Review goals with front desk.
Pick a plan.
Set renewal reminder.
Track attendance."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add clients.
2. Create a membership or pack job.
3. Schedule classes.
4. Track mats and retail.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: members, inventory, invoices, scheduling.
Staff: class check-in and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Retail mats show zero but shelf is full', 'body' => "Adjust inventory after receiving. Link packs to open retail SKUs. Recount weekly."],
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
