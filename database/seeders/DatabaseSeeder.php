<?php

namespace Database\Seeders;

use App\Models\Listing;
use App\Models\Tag;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $employer = User::create([
            'name' => 'TalentBridge Employer',
            'email' => 'employer@talentbridge.dev',
            'password' => Hash::make('password'),
        ]);

        $tagNames = ['Laravel', 'PHP', 'Redis', 'Python', 'Data Science', 'NGINX', 'Remote', 'Full-Time'];
        $tags = collect($tagNames)->mapWithKeys(function ($name) {
            return [$name => Tag::create(['name' => $name, 'slug' => Str::slug($name)])];
        });

        $roles = [
            [
                'title' => 'Senior Laravel & Distributed Systems Engineer',
                'company' => 'Meridian Cloud Systems',
                'location' => 'London, UK (Hybrid / Remote)',
                'is_highlighted' => true,
                'tags' => ['Laravel', 'PHP', 'Redis', 'Remote'],
                'hours_ago' => 3,
                'content' => '<p>Lead the architecture of high-throughput multi-tenant Laravel 11+ backends handling 12,000+ requests per second behind NGINX reverse proxies and sharded Redis clusters.</p><h3 class="text-lg font-bold text-gray-900 mt-4">What You Will Build</h3><ul class="list-disc pl-5 space-y-1"><li>Zero-downtime queue pipelines with Laravel Horizon, idempotent transactional outboxes, and Redis Sentinel failover.</li><li>High-performance SQLite, MySQL, and PostgreSQL query optimization with automated profiling and composite indexing.</li><li>Clean Blade, Inertia, and Livewire operational portals backed by Pest integration suites.</li></ul><h3 class="text-lg font-bold text-gray-900 mt-4">Compensation &amp; Benefits</h3><p>£85,000 – £105,000 base salary, equity package, remote hardware stipend, and dedicated conference budget.</p>',
            ],
            [
                'title' => 'Applied Machine Learning & Data Science Engineer',
                'company' => 'Northstar AI Labs',
                'location' => 'Remote (Europe / UK)',
                'is_highlighted' => true,
                'tags' => ['Python', 'Data Science', 'Remote', 'Full-Time'],
                'hours_ago' => 6,
                'content' => '<p>Design and productionize explainable tabular ML models, SHAP interpretability pipelines, and real-time NLP scoring microservices in Python 3.13.</p><h3 class="text-lg font-bold text-gray-900 mt-4">Responsibilities</h3><ul class="list-disc pl-5 space-y-1"><li>Build end-to-end feature pipelines, holdout evaluation suites, and drift monitoring dashboards.</li><li>Collaborate with backend engineers to serve ONNX and scikit-learn models at sub-30ms p99 latency.</li></ul>',
            ],
            [
                'title' => 'Staff Infrastructure Engineer — NGINX & Redis Edge',
                'company' => 'Veloce Edge Network',
                'location' => 'Manchester, UK / Remote',
                'is_highlighted' => true,
                'tags' => ['NGINX', 'Redis', 'Remote', 'Full-Time'],
                'hours_ago' => 11,
                'content' => '<p>Own global HTTP/3 QUIC termination, TLS 1.3 security hardening, microcaching rules, and multi-region Redis Cluster failover topologies.</p>',
            ],
            [
                'title' => 'Full-Stack Laravel + Vue 3 Product Engineer',
                'company' => 'Kestrel Commerce',
                'location' => 'Berlin, Germany (Remote)',
                'is_highlighted' => false,
                'tags' => ['Laravel', 'PHP', 'Remote'],
                'hours_ago' => 18,
                'content' => '<p>Ship multi-vendor checkout flows, real-time inventory dashboards, and webhooks using Laravel, Inertia.js, Vue 3, and Tailwind CSS.</p>',
            ],
            [
                'title' => 'Geospatial Data Scientist (Mobility & Routing)',
                'company' => 'AtlasFlow Mobility',
                'location' => 'London, UK',
                'is_highlighted' => false,
                'tags' => ['Python', 'Data Science', 'Full-Time'],
                'hours_ago' => 24,
                'content' => '<p>Model urban corridor demand, H3 hex-bin spatial clustering, and fleet dispatch optimization using Python, PyDeck, Folium, and PostGIS.</p>',
            ],
            [
                'title' => 'Backend PHP 8.4 Platform Engineer',
                'company' => 'ForgeCraft Industrial',
                'location' => 'Remote (Global)',
                'is_highlighted' => false,
                'tags' => ['Laravel', 'PHP', 'NGINX', 'Remote'],
                'hours_ago' => 32,
                'content' => '<p>Build B2B ERP order workflows, PDF billing engines, and resilient API integrations with strict type safety and automated CI/CD.</p>',
            ],
            [
                'title' => 'Quantitative Analytics & Experimentation Scientist',
                'company' => 'QuantFolio Research',
                'location' => 'Zurich / Remote',
                'is_highlighted' => false,
                'tags' => ['Python', 'Data Science', 'Remote'],
                'hours_ago' => 45,
                'content' => '<p>Lead Monte Carlo portfolio simulations, Bayesian A/B experimentation platforms, and risk attribution models for institutional teams.</p>',
            ],
            [
                'title' => 'Lead SaaS Backend Developer (Laravel + Redis)',
                'company' => 'PulseOps Telemetry',
                'location' => 'Dublin, Ireland (Hybrid)',
                'is_highlighted' => false,
                'tags' => ['Laravel', 'Redis', 'Full-Time'],
                'hours_ago' => 58,
                'content' => '<p>Scale real-time SaaS telemetry ingestion, billing webhooks, and multi-tenant role-based permissions for 500+ enterprise teams.</p>',
            ],
        ];

        foreach ($roles as $idx => $r) {
            $createdAt = Carbon::now()->subHours($r['hours_ago']);
            $listing = Listing::create([
                'user_id' => $employer->id,
                'title' => $r['title'],
                'slug' => Str::slug($r['title']) . '-' . ($idx + 101),
                'company' => $r['company'],
                'location' => $r['location'],
                'logo' => null,
                'is_highlighted' => $r['is_highlighted'],
                'is_active' => true,
                'content' => $r['content'],
                'apply_link' => 'https://hashim.me.uk/#contact',
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ]);

            $listing->tags()->attach(collect($r['tags'])->map(fn ($t) => $tags[$t]->id)->all());
        }
    }
}
