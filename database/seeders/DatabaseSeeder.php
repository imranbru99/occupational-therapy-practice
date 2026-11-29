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
                'phone' => '(608) 555-0151',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@gripwiseot.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(608) 555-0151',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'frontdesk@gripwiseot.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(608) 555-0151',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Gripwise OT Practice',
            'company_phone' => '(608) 555-0151',
            'company_email' => 'hello@gripwiseot.example',
            'whatsapp' => '16085550151',
            'service_area' => 'Madison, Middleton, Fitchburg, Sun Prairie & Dane County',
            'tax_rate' => '5.50',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'OT Evaluation Visit', 'sku' => 'OT-EVAL', 'category' => 'service', 'unit_cost' => 100, 'unit_price' => 255, 'stock_qty' => 999],
            ['name' => 'Hand Therapy Session', 'sku' => 'OT-HAND', 'category' => 'service', 'unit_cost' => 70, 'unit_price' => 165, 'stock_qty' => 999],
            ['name' => 'Workplace Adapt Visit', 'sku' => 'OT-WORK', 'category' => 'service', 'unit_cost' => 95, 'unit_price' => 240, 'stock_qty' => 999],
            ['name' => 'Splint Material Kit', 'sku' => 'SUP-SPLINT', 'category' => 'supplies', 'unit_cost' => 28, 'unit_price' => 85, 'stock_qty' => 45],
            ['name' => 'Adaptive Grip Aid', 'sku' => 'SUP-GRIP', 'category' => 'supplies', 'unit_cost' => 12, 'unit_price' => 35, 'stock_qty' => 60],
            ['name' => 'ADL Practice Kit (loan)', 'sku' => 'EQ-ADL', 'category' => 'equipment', 'unit_cost' => 10, 'unit_price' => 0, 'stock_qty' => 20],
            ['name' => 'Home Program Pack', 'sku' => 'DOC-HOME', 'category' => 'supplies', 'unit_cost' => 4, 'unit_price' => 0, 'stock_qty' => 200],
            ['name' => 'Caregiver Coach Session', 'sku' => 'OT-CARE', 'category' => 'service', 'unit_cost' => 65, 'unit_price' => 145, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Helen Brooks', 'email' => 'helen@example.com', 'phone' => '(608) 555-3301', 'company' => null, 'city' => 'Madison', 'state' => 'WI', 'zip' => '53703', 'address' => '100 State St'],
            ['name' => 'Tom Nguyen', 'email' => 'tom@capitalhand.com', 'phone' => '(608) 555-3310', 'company' => 'Capital Hand Surgery', 'city' => 'Madison', 'state' => 'WI', 'zip' => '53715', 'address' => '700 S Park St'],
            ['name' => 'Sara Klein', 'email' => 'ops@middletonworks.com', 'phone' => '(608) 555-3399', 'company' => 'Middleton Works OT Referrals', 'city' => 'Middleton', 'state' => 'WI', 'zip' => '53562', 'address' => '7500 Hubbard Ave'],
            ['name' => 'Diego Alvarez', 'email' => 'diego.alvarez@example.com', 'phone' => '(608) 555-3188', 'company' => null, 'city' => 'Fitchburg', 'state' => 'WI', 'zip' => '53711', 'address' => '5520 Research Park Dr'],
            ['name' => 'Nina Patel', 'email' => 'nina@sunprairiehr.org', 'phone' => '(608) 555-3177', 'company' => 'Sun Prairie HR Coop', 'city' => 'Sun Prairie', 'state' => 'WI', 'zip' => '53590', 'address' => '300 E Main St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'OT eval — kitchen ADLs', 'service_type' => 'eval', 'status' => 'scheduled', 'sq_ft' => 1, 'quoted_amount' => 255],
            ['customer' => 1, 'title' => 'Hand therapy — Capital Hand referral', 'service_type' => 'hand', 'status' => 'in_progress', 'sq_ft' => 8, 'quoted_amount' => 1320],
            ['customer' => 2, 'title' => 'Workplace adapt — desk tools', 'service_type' => 'work', 'status' => 'quoted', 'sq_ft' => 2, 'quoted_amount' => 480],
            ['customer' => 3, 'title' => 'Custom splint — Helen Brooks', 'service_type' => 'splint', 'status' => 'completed', 'sq_ft' => 2, 'quoted_amount' => 210, 'final_amount' => 205],
            ['customer' => 4, 'title' => 'Caregiver coaching — family', 'service_type' => 'caregiver', 'status' => 'invoiced', 'sq_ft' => 2, 'quoted_amount' => 290, 'final_amount' => 285],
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
                    'notes' => 'Seeded demo job for Gripwise ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (5.50/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+5.50/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+5.50/100), 2) : 0,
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
            ['title' => 'Eval — Helen Brooks ADLs'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'eval',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Hand therapy — Capital referral'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'therapy',
                'starts_at' => now()->addDays(2)->setTime(11, 0),
                'ends_at' => now()->addDays(2)->setTime(12, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why OT Evaluations Should Start With a Real Task',
                'excerpt' => 'Kitchens beat clipboards.',
                'cover' => 'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?auto=format&fit=crop&w=1200&q=80',
                'body' => "Gripwise practices the jar, keyboard, or tool task that actually failed at home or work.",
            ],
            [
                'title' => 'Hand Therapy Metrics Clients Can See',
                'excerpt' => 'Grip numbers motivate better than vague encouragement.',
                'cover' => 'https://images.unsplash.com/photo-1516549655169-df83a0774514?auto=format&fit=crop&w=1200&q=80',
                'body' => "We chart ROM and grip so progress is visible between visits.",
            ],
            [
                'title' => 'Workplace Adaptations Employers Will Fund',
                'excerpt' => 'Written recommendations beat hallway suggestions.',
                'cover' => 'https://images.unsplash.com/photo-1581595220892-b24562b8b30b?auto=format&fit=crop&w=1200&q=80',
                'body' => "Visit notes include tool, schedule, and desk changes case managers can approve.",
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
            ['category' => 'issues', 'title' => 'Home program not completed between visits', 'body' => "1. Shorten the program.
2. Match tools to the real kitchen/desk.
3. Add a caregiver coach session.
4. Update goals on the case."],
            ['category' => 'issues', 'title' => 'Splint causing skin pressure', 'body' => "Adjust or remake the splint, document skin status, and log materials used."],
            ['category' => 'guides', 'title' => 'Prep for OT evaluation', 'body' => "1. List the tasks you cannot complete.
2. Bring braces or prior splints.
3. Note work duties.
4. Wear clothing that allows exam access."],
            ['category' => 'guides', 'title' => 'From evaluation to discharge', 'body' => "Eval.
Goal setting.
Therapy sessions.
Home program.
Workplace notes if needed.
Discharge summary.
Invoice closed."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add clients.
2. Create an OT plan job.
3. Schedule evals and sessions.
4. Track splint supplies.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: cases, inventory, invoices, scheduling.
Staff: front desk and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'ADL kit still marked loaned', 'body' => "Return kits on completed cases. Adjust stock after physical count."],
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
