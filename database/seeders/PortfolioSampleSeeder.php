<?php

namespace Database\Seeders;

use App\Models\PortfolioProject;
use Illuminate\Database\Seeder;

class PortfolioSampleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $publishedAt = now();
        $samples = [
            [
                'slug' => 'sample-enterprise-operations-platform',
                'title' => 'Sample Concept: Enterprise Operations Platform',
                'category' => 'Enterprise Software',
                'industry' => 'Illustrative sample',
                'summary' => 'Illustrative concept only—not a real client project. Replace this sample with an approved case study when ready.',
                'challenge' => 'Sample scenario: teams rely on separate tools and need a clearer view of routine work, ownership, and progress.',
                'solution' => 'Concept: a centralized workspace that brings selected workflows, reporting, and system integrations together.',
                'process' => 'Example approach: map user needs and data boundaries, prototype key workflows, build in reviewable iterations, and test before a planned rollout.',
                'technologies' => 'Illustrative stack: Laravel, MySQL, API integrations',
                'results' => null,
                'image_path' => 'assets/images/portfolio/enterprise-operations.svg',
                'is_published' => true,
                'published_at' => $publishedAt,
            ],
            [
                'slug' => 'sample-responsive-service-website',
                'title' => 'Sample Concept: Responsive Service Website',
                'category' => 'Web Development',
                'industry' => 'Illustrative sample',
                'summary' => 'Illustrative concept only—not a real client project. Replace this sample with an approved case study when ready.',
                'challenge' => 'Sample scenario: a service business needs a clear, accessible website that explains its offering across desktop and mobile.',
                'solution' => 'Concept: a responsive website with structured service information, accessible navigation, and clear enquiry paths.',
                'process' => 'Example approach: organize the content, design responsive page layouts, implement the interface, and validate accessibility and browser behavior.',
                'technologies' => 'Illustrative stack: Laravel, Blade, responsive CSS',
                'results' => null,
                'image_path' => 'assets/images/portfolio/responsive-website.svg',
                'is_published' => true,
                'published_at' => $publishedAt,
            ],
            [
                'slug' => 'sample-field-operations-app',
                'title' => 'Sample Concept: Field Operations App',
                'category' => 'Mobile Applications',
                'industry' => 'Illustrative sample',
                'summary' => 'Illustrative concept only—not a real client project. Replace this sample with an approved case study when ready.',
                'challenge' => 'Sample scenario: mobile teams need convenient access to assigned work and a consistent way to share updates.',
                'solution' => 'Concept: a mobile app for viewing assignments, recording progress, and keeping field updates organized.',
                'process' => 'Example approach: map field workflows, prototype common tasks, implement the app and service interfaces, and test on target devices.',
                'technologies' => 'Illustrative stack: Flutter, REST API, mobile notifications',
                'results' => null,
                'image_path' => 'assets/images/portfolio/field-operations-app.svg',
                'is_published' => true,
                'published_at' => $publishedAt,
            ],
            [
                'slug' => 'sample-customer-portal-experience',
                'title' => 'Sample Concept: Customer Portal Experience',
                'category' => 'UI/UX Design',
                'industry' => 'Illustrative sample',
                'summary' => 'Illustrative concept only—not a real client project. Replace this sample with an approved case study when ready.',
                'challenge' => 'Sample scenario: customers need a simpler way to find account information and complete common tasks.',
                'solution' => 'Concept: a user-centered portal experience with clear navigation, reusable interface patterns, and accessible interactions.',
                'process' => 'Example approach: explore user needs, map journeys, prototype key screens, review feedback, and document a reusable design system.',
                'technologies' => 'Illustrative tools: Figma, prototyping, accessibility review',
                'results' => null,
                'image_path' => 'assets/images/portfolio/customer-portal-design.svg',
                'is_published' => true,
                'published_at' => $publishedAt,
            ],
            [
                'slug' => 'sample-approval-workflow-automation',
                'title' => 'Sample Concept: Approval Workflow Automation',
                'category' => 'Automation Solutions',
                'industry' => 'Illustrative sample',
                'summary' => 'Illustrative concept only—not a real client project. Replace this sample with an approved case study when ready.',
                'challenge' => 'Sample scenario: requests move through manual handoffs, making ownership and approval status difficult to follow.',
                'solution' => 'Concept: a configurable workflow for request intake, validation, human approvals, and an auditable status history.',
                'process' => 'Example approach: map the current process, define approval rules, prototype notifications, implement the workflow, and test exception paths.',
                'technologies' => 'Illustrative stack: workflow engine, REST APIs, email notifications',
                'results' => null,
                'image_path' => 'assets/images/portfolio/approval-workflow.svg',
                'is_published' => true,
                'published_at' => $publishedAt,
            ],
            [
                'slug' => 'sample-business-management-workspace',
                'title' => 'Sample Concept: Business Management Workspace',
                'category' => 'Business Management Systems',
                'industry' => 'Illustrative sample',
                'summary' => 'Illustrative concept only—not a real client project. Replace this sample with an approved case study when ready.',
                'challenge' => 'Sample scenario: a growing business wants a more organized view of routine records, tasks, and operational information.',
                'solution' => 'Concept: a role-aware workspace that groups selected business records and everyday management tasks.',
                'process' => 'Example approach: identify user roles, define core records, prototype the main workflows, implement in stages, and verify permissions.',
                'technologies' => 'Illustrative stack: Laravel, relational database, role-based access',
                'results' => null,
                'image_path' => 'assets/images/portfolio/business-workspace.svg',
                'is_published' => true,
                'published_at' => $publishedAt,
            ],
        ];

        foreach ($samples as $sample) {
            $project = PortfolioProject::query()->firstOrCreate(
                ['slug' => $sample['slug']],
                $sample,
            );

            if ($project->wasRecentlyCreated || $project->image_path !== null) {
                continue;
            }

            $project->image_path = $sample['image_path'];
            $project->save();
        }
    }
}
