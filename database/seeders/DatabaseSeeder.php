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
                'phone' => '(303) 555-0191',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@cipherlaneescape.example'],
            [
                'name' => 'Chris Delgado',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(303) 555-0191',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'gamemasters@cipherlaneescape.example'],
            [
                'name' => 'Maya Quinn',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(303) 555-0191',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Cipherlane Escape Co.',
            'company_phone' => '(303) 555-0191',
            'company_email' => 'hello@cipherlaneescape.example',
            'whatsapp' => '13035550191',
            'service_area' => 'Denver, Aurora, Lakewood, Boulder & Front Range',
            'tax_rate' => '8.31',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Public Ticket (Player)', 'sku' => 'ESC-TICK', 'category' => 'service', 'unit_cost' => 12, 'unit_price' => 38, 'stock_qty' => 999],
            ['name' => 'Private Buyout Slot', 'sku' => 'ESC-BUY', 'category' => 'service', 'unit_cost' => 180, 'unit_price' => 520, 'stock_qty' => 999],
            ['name' => 'Corporate Team Build', 'sku' => 'ESC-CORP', 'category' => 'service', 'unit_cost' => 250, 'unit_price' => 780, 'stock_qty' => 999],
            ['name' => 'Franchise Discovery Call', 'sku' => 'ESC-FRAN', 'category' => 'service', 'unit_cost' => 0, 'unit_price' => 0, 'stock_qty' => 999],
            ['name' => 'Prop Battery Pack', 'sku' => 'INV-BATT', 'category' => 'inventory', 'unit_cost' => 4, 'unit_price' => 12, 'stock_qty' => 200],
            ['name' => 'Spare Combination Lock', 'sku' => 'INV-LOCK', 'category' => 'inventory', 'unit_cost' => 8, 'unit_price' => 22, 'stock_qty' => 60],
            ['name' => 'Reset Kit Bundle', 'sku' => 'KIT-RESET', 'category' => 'supplies', 'unit_cost' => 18, 'unit_price' => 0, 'stock_qty' => 35],
            ['name' => 'Photo Package Add-on', 'sku' => 'ESC-PHOTO', 'category' => 'service', 'unit_cost' => 10, 'unit_price' => 35, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Elena Ruiz', 'email' => 'elena.ruiz@example.com', 'phone' => '(303) 555-6601', 'company' => null, 'city' => 'Denver', 'state' => 'CO', 'zip' => '80202', 'address' => '1601 Wazee St'],
            ['name' => 'Jordan Hale', 'email' => 'jordan@frontlinetech.example', 'phone' => '(303) 555-6610', 'company' => 'Frontline Tech HR', 'city' => 'Denver', 'state' => 'CO', 'zip' => '80205', 'address' => '2500 Larimer St'],
            ['name' => 'Sofia Park', 'email' => 'ops@aurorayouth.example', 'phone' => '(720) 555-6699', 'company' => 'Aurora Youth League', 'city' => 'Aurora', 'state' => 'CO', 'zip' => '80012', 'address' => '15151 E Alameda Pkwy'],
            ['name' => 'Ben Cole', 'email' => 'ben.cole@example.com', 'phone' => '(303) 555-6188', 'company' => null, 'city' => 'Lakewood', 'state' => 'CO', 'zip' => '80226', 'address' => '445 S Allison Pkwy'],
            ['name' => 'Rina Patel', 'email' => 'rina@boulderlabs.example', 'phone' => '(303) 555-6177', 'company' => 'Boulder Labs Outing', 'city' => 'Boulder', 'state' => 'CO', 'zip' => '80302', 'address' => '1900 9th St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Public booking - Elena Ruiz', 'service_type' => 'booking', 'status' => 'scheduled', 'sq_ft' => 1, 'quoted_amount' => 152],
            ['customer' => 1, 'title' => 'Corporate - Frontline Tech', 'service_type' => 'corporate', 'status' => 'in_progress', 'sq_ft' => 1, 'quoted_amount' => 780],
            ['customer' => 2, 'title' => 'Buyout - Aurora Youth', 'service_type' => 'buyout', 'status' => 'quoted', 'sq_ft' => 1, 'quoted_amount' => 520],
            ['customer' => 3, 'title' => 'Photo package - Ben Cole', 'service_type' => 'photo', 'status' => 'completed', 'sq_ft' => 1, 'quoted_amount' => 35, 'final_amount' => 35],
            ['customer' => 4, 'title' => 'Franchise discovery - Boulder Labs', 'service_type' => 'franchise', 'status' => 'invoiced', 'sq_ft' => 1, 'quoted_amount' => 0, 'final_amount' => 0],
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
                    'notes' => 'Seeded demo job for Cipherlane ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.31/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.31/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.31/100), 2) : 0,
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
            ['title' => 'Room booking - Elena Ruiz'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'booking',
                'starts_at' => now()->addDays(1)->setTime(18, 0),
                'ends_at' => now()->addDays(1)->setTime(19, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Corporate build - Frontline Tech'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'corporate',
                'starts_at' => now()->addDays(2)->setTime(13, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'How Cipherlane Times a Room Reset',
                'excerpt' => 'Checklists beat memory.',
                'cover' => 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=1200&q=80',
                'body' => 'Every prop has a home so the next group starts fair.',
            ],
            [
                'title' => 'Corporate Escapes That Actually Build Teams',
                'excerpt' => 'Debriefs matter more than the timer.',
                'cover' => 'https://images.unsplash.com/photo-1552664730-d307ca884978?auto=format&fit=crop&w=1200&q=80',
                'body' => 'Facilitators connect puzzle roles to workplace habits.',
            ],
            [
                'title' => 'What Franchise Discovery Covers',
                'excerpt' => 'Territory, buildouts, and ops training.',
                'cover' => 'https://images.unsplash.com/photo-1556761175-5973dc0f32e7?auto=format&fit=crop&w=1200&q=80',
                'body' => 'Operators leave with a clear multi-location roadmap.',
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
            ['category' => 'issues', 'title' => 'Group arrived late for slot', 'body' => "1. Offer the next available start.
2. Shorten intro if needed.
3. Do not spoil puzzles.
4. Note the delay on the Cipherlane booking."],
            ['category' => 'issues', 'title' => 'Prop missing mid-reset', 'body' => "Pull from spare inventory SKU, complete checklist, then reorder."],
            ['category' => 'guides', 'title' => 'Prep for a private buyout', 'body' => "1. Confirm headcount.
2. Pick room theme.
3. Add photo package if desired.
4. Arrive 15 minutes early."],
            ['category' => 'guides', 'title' => 'From ticket to post-game photo', 'body' => "Book.
Check in.
Brief.
Play.
Reset.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add customers.
2. Create room bookings.
3. Track prop inventory.
4. Schedule resets.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: bookings, inventory, invoices, scheduling.
Staff: check-in and reset updates."],
            ['category' => 'troubleshoot', 'title' => 'Guest cannot find booking QR', 'body' => "Resend the ticket email and confirm the correct party record."],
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