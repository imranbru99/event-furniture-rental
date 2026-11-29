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
                'phone' => '(404) 555-0219',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@seatspan.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(404) 555-0219',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'crew@seatspan.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(404) 555-0219',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Seatspan Event Furnishings',
            'company_phone' => '(404) 555-0219',
            'company_email' => 'hello@seatspan.example',
            'whatsapp' => '14045550219',
            'service_area' => 'Atlanta, Decatur, Marietta, Alpharetta & Metro Atlanta',
            'tax_rate' => '8.90',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => '60in Round Table (day)', 'sku' => 'EF-TBL-60', 'category' => 'equipment', 'unit_cost' => 8, 'unit_price' => 18, 'stock_qty' => 200],
            ['name' => 'Chiavari Chair (day)', 'sku' => 'EF-CHV', 'category' => 'equipment', 'unit_cost' => 2, 'unit_price' => 6, 'stock_qty' => 2500],
            ['name' => 'Lounge Sofa Set', 'sku' => 'EF-LNG', 'category' => 'equipment', 'unit_cost' => 45, 'unit_price' => 120, 'stock_qty' => 40],
            ['name' => 'Cocktail High-Top', 'sku' => 'EF-CTK', 'category' => 'equipment', 'unit_cost' => 6, 'unit_price' => 14, 'stock_qty' => 180],
            ['name' => 'Farm Table 8ft', 'sku' => 'EF-FRM', 'category' => 'equipment', 'unit_cost' => 20, 'unit_price' => 55, 'stock_qty' => 60],
            ['name' => 'Staged Delivery Crew', 'sku' => 'EF-STG', 'category' => 'service', 'unit_cost' => 80, 'unit_price' => 220, 'stock_qty' => 999],
            ['name' => 'Strike & Pickup', 'sku' => 'EF-STR', 'category' => 'service', 'unit_cost' => 60, 'unit_price' => 180, 'stock_qty' => 999],
            ['name' => 'Damage Deposit Hold', 'sku' => 'EF-DEP', 'category' => 'service', 'unit_cost' => 50, 'unit_price' => 200, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Harper Lane', 'email' => 'harper@peachplanners.example', 'phone' => '(404) 555-3301', 'company' => 'Peach Planners', 'city' => 'Atlanta', 'state' => 'GA', 'zip' => '30308', 'address' => '300 Peachtree St'],
            ['name' => 'Diego Morales', 'email' => 'diego@midtownvenues.example', 'phone' => '(404) 555-3310', 'company' => 'Midtown Venues', 'city' => 'Atlanta', 'state' => 'GA', 'zip' => '30309', 'address' => '1400 W Peachtree'],
            ['name' => 'Quinn Avery', 'email' => 'ops@decaturevents.example', 'phone' => '(404) 555-3399', 'company' => 'Decatur Events Lab', 'city' => 'Decatur', 'state' => 'GA', 'zip' => '30030', 'address' => '100 Clairemont'],
            ['name' => 'Riley Cho', 'email' => 'riley.cho@example.com', 'phone' => '(770) 555-3188', 'company' => null, 'city' => 'Marietta', 'state' => 'GA', 'zip' => '30060', 'address' => '50 Powder Springs'],
            ['name' => 'Taylor Brooks', 'email' => 'taylor@alpharettaops.example', 'phone' => '(678) 555-3177', 'company' => 'Alpharetta Ops Co', 'city' => 'Alpharetta', 'state' => 'GA', 'zip' => '30009', 'address' => '3000 Old Milton'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Wedding dinner — 220 seats', 'service_type' => 'banquet', 'status' => 'scheduled', 'sq_ft' => 220, 'quoted_amount' => 2860],
            ['customer' => 1, 'title' => 'Chiavari gold — corporate gala', 'service_type' => 'chiavari', 'status' => 'in_progress', 'sq_ft' => 300, 'quoted_amount' => 1800],
            ['customer' => 2, 'title' => 'Lounge patio cocktail hour', 'service_type' => 'lounge', 'status' => 'quoted', 'sq_ft' => 40, 'quoted_amount' => 480],
            ['customer' => 3, 'title' => 'Staged delivery — Midtown venue', 'service_type' => 'staging', 'status' => 'completed', 'sq_ft' => 1, 'quoted_amount' => 220, 'final_amount' => 220],
            ['customer' => 4, 'title' => 'Cocktail high-tops — networking', 'service_type' => 'cocktail', 'status' => 'invoiced', 'sq_ft' => 24, 'quoted_amount' => 336, 'final_amount' => 320],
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
                    'notes' => 'Seeded demo job for Seatspan ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.90/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.90/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.90/100), 2) : 0,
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
            ['title' => 'Stage floor — Peach wedding'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'staging',
                'starts_at' => now()->addDays(1)->setTime(8, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Strike — Midtown gala'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'strike',
                'starts_at' => now()->addDays(2)->setTime(22, 0),
                'ends_at' => now()->addDays(2)->setTime(24, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Guest Count Changes Without Empty Trucks',
                'excerpt' => 'Add chairs before the truck leaves, not after doors open.',
                'cover' => 'https://images.unsplash.com/photo-1519167758481-83f550bb49b3?auto=format&fit=crop&w=1200&q=80',
                'body' => "Seatspan holds SKUs against floor plans so last-minute RSVPs do not invent chairs.",
            ],
            [
                'title' => 'Lounge Clusters That Photograph Clean',
                'excerpt' => 'Ottomans need placement sketches, not guesses.',
                'cover' => 'https://images.unsplash.com/photo-1464366400600-7168b8af9bc3?auto=format&fit=crop&w=1200&q=80',
                'body' => "We include cluster notes so patio photos match the planner deck.",
            ],
            [
                'title' => 'Strike Notes Protect Deposits',
                'excerpt' => 'Missing chiavari legs show up at 1am.',
                'cover' => 'https://images.unsplash.com/photo-1478146896981-b80fe463b330?auto=format&fit=crop&w=1200&q=80',
                'body' => "Strike crews log damage before deposits close.",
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
            ['category' => 'issues', 'title' => 'Chair finish mismatch on site', 'body' => "Pause setup, check SKU finish notes, swap from truck reserve, and photo the correction."],
            ['category' => 'issues', 'title' => 'Floor plan exceeds truck capacity', 'body' => "Split into two loads, update ERP windows, and confirm venue dock times."],
            ['category' => 'guides', 'title' => 'Planner checklist before staging', 'body' => "1. Lock guest count.
2. Share floor plan.
3. Confirm load-in.
4. Note linen colors."],
            ['category' => 'guides', 'title' => 'From quote to strike', 'body' => "Quote.
Deposit.
Pull inventory.
Stage.
Event.
Strike.
Close invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add customers.
2. Create event jobs.
3. Schedule staging/strike.
4. Track furniture inventory.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: events, inventory, invoices, scheduling.
Staff: staging and strike updates."],
            ['category' => 'troubleshoot', 'title' => 'Seats show available but warehouse empty', 'body' => "Return units from closed jobs. Adjust stock after count. Check open events holding chairs."],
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
