<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Plan;

class PlansSeeder extends Seeder
{
    public function run(): void
    {
        $plans = [
            [
                'name'                   => 'Free',
                'slug'                   => 'free',
                'description'            => 'Get started and explore the platform.',
                'price_monthly'          => 0,
                'price_yearly'           => 0,
                'currency'               => 'USD',
                'max_saved_scholarships' => 5,
                'max_applications'       => 3,
                'max_comparisons'        => 2,
                'has_ai_matcher'         => false,
                'has_essay_review'       => false,
                'has_deadline_alerts'    => false,
                'has_api_access'         => false,
                'has_priority_support'   => false,
                'api_requests_per_day'   => 0,
                'badge_color'            => '#6B7280',
                'icon'                   => '🆓',
                'is_popular'             => false,
                'is_active'              => true,
                'sort_order'             => 1,
                'features'               => [
                    'Explore 5,000+ scholarships',
                    'Save up to 5 scholarships',
                    'Track up to 3 applications',
                    'University directory access',
                    'Basic search & filters',
                ],
            ],
            [
                'name'                   => 'Pro',
                'slug'                   => 'pro',
                'description'            => 'Everything you need to find and apply for scholarships.',
                'price_monthly'          => 19,
                'price_yearly'           => 179,
                'currency'               => 'USD',
                'max_saved_scholarships' => 100,
                'max_applications'       => 30,
                'max_comparisons'        => 10,
                'has_ai_matcher'         => true,
                'has_essay_review'       => false,
                'has_deadline_alerts'    => true,
                'has_api_access'         => false,
                'has_priority_support'   => false,
                'api_requests_per_day'   => 0,
                'badge_color'            => '#3B82F6',
                'icon'                   => '⭐',
                'is_popular'             => true,
                'is_active'              => true,
                'sort_order'             => 2,
                'features'               => [
                    'Everything in Free',
                    'Save up to 100 scholarships',
                    'Track up to 30 applications',
                    'AI Scholarship Matcher',
                    'Deadline alerts & reminders',
                    'Advanced search filters',
                    'Compare up to 10 universities',
                    'Export results to PDF',
                ],
            ],
            [
                'name'                   => 'Elite',
                'slug'                   => 'elite',
                'description'            => 'Maximum power for serious scholarship hunters.',
                'price_monthly'          => 49,
                'price_yearly'           => 399,
                'currency'               => 'USD',
                'max_saved_scholarships' => -1,
                'max_applications'       => -1,
                'max_comparisons'        => -1,
                'has_ai_matcher'         => true,
                'has_essay_review'       => true,
                'has_deadline_alerts'    => true,
                'has_api_access'         => true,
                'has_priority_support'   => true,
                'api_requests_per_day'   => 1000,
                'badge_color'            => '#8B5CF6',
                'icon'                   => '💎',
                'is_popular'             => false,
                'is_active'              => true,
                'sort_order'             => 3,
                'features'               => [
                    'Everything in Pro',
                    'Unlimited saves & applications',
                    'AI Essay Review (powered by GPT-4)',
                    'Priority email support',
                    'API access (1,000 req/day)',
                    'Personalized advisor matching',
                    'Exclusive webinars & workshops',
                    'Early access to new features',
                ],
            ],
        ];

        foreach ($plans as $planData) {
            Plan::updateOrCreate(['slug' => $planData['slug']], $planData);
        }

        $this->command->info('✅ Plans seeded: Free, Pro, Elite');
    }
}
