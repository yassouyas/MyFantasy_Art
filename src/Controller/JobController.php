<?php
// src/Controller/JobController.php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class JobController extends AbstractController
{
    #[Route('/jobs', name: 'jobs')]
    public function index(): Response
    {
        $jobs = $this->getJobsData();

        $categories = ['All', 'Art & Design', 'Writing & Lore', '3D & Modeling', 'Animation & VFX', 'Design & UI'];
        $locations = ['All Locations', 'Remote', 'Montreal', 'Toronto', 'Vancouver', 'Worldwide'];

        return $this->render('jobs/index.html.twig', [
            'jobs' => $jobs,
            'categories' => $categories,
            'locations' => $locations
        ]);
    }

    #[Route('/jobs/{id}', name: 'job_view')]
    public function view(int $id): Response
    {
        $jobs = $this->getJobsData();
        
        $job = null;
        foreach ($jobs as $j) {
            if ($j['id'] === $id) {
                $job = $j;
                break;
            }
        }

        if (!$job) {
            throw $this->createNotFoundException('Job not found');
        }

        // Get related jobs (same category, excluding current job)
        $relatedJobs = array_filter($jobs, function($j) use ($job, $id) {
            return $j['category'] === $job['category'] && $j['id'] !== $id;
        });

        // Limit to 3 related jobs
        $relatedJobs = array_slice($relatedJobs, 0, 3);

        return $this->render('jobs/view.html.twig', [
            'job' => $job,
            'relatedJobs' => $relatedJobs
        ]);
    }

    #[Route('/jobs/apply/{id}', name: 'job_apply')]
    public function apply(int $id): Response
    {
        $jobs = $this->getJobsData();
        
        $job = null;
        foreach ($jobs as $j) {
            if ($j['id'] === $id) {
                $job = $j;
                break;
            }
        }

        if (!$job) {
            throw $this->createNotFoundException('Job not found');
        }

        return $this->render('jobs/joboffer.html.twig', [
            'job' => $job,
            'jobTitle' => $job['title'],
            'company' => $job['company']
        ]);
    }

    #[Route('/jobs/success-apply', name: 'job_apply_success')]
    public function applySuccess(): Response
    {
        $jobs = $this->getJobsData();
        $job = $jobs[0]; // Use first job for demo

        return $this->render('jobs/apply_success.html.twig', [
            'jobTitle' => $job['title'],
            'company' => $job['company']
        ]);
    }

    private function getJobsData(): array
    {
        return [
            [
                'id' => 1,
                'title' => 'Fantasy Character Artist',
                'company' => 'Mystic Realms Studio',
                'location' => 'Remote / Canada',
                'type' => 'Full-time',
                'salary' => '$60k - $85k CAD',
                'category' => 'Art & Design',
                'description' => 'Seeking talented artists to create magical characters for our upcoming fantasy RPG game. Bring mythical creatures and heroic figures to life!',
                'detailedDescription' => '<p>As a Fantasy Character Artist at Mystic Realms Studio, you will be responsible for creating stunning character designs that bring our fantasy world to life. You will collaborate with our art director, game designers, and writers to develop characters that are both visually striking and narratively compelling.</p>
                <p><strong>Key Responsibilities:</strong></p>
                <ul>
                    <li>Create original character concepts and designs</li>
                    <li>Develop character sheets with multiple views</li>
                    <li>Work closely with 3D modelers to ensure designs translate well</li>
                    <li>Participate in art reviews and provide constructive feedback</li>
                    <li>Maintain consistency with established art style and world lore</li>
                </ul>',
                'requirements' => ['3+ years experience in character design', 'Strong portfolio showcasing fantasy characters', 'Proficiency in Photoshop/Procreate', 'Understanding of anatomy and proportions', 'Ability to work in a collaborative environment'],
                'niceToHave' => ['Experience with 3D software (Blender, ZBrush)', 'Traditional art background', 'Knowledge of game development pipelines', 'Familiarity with fantasy literature and mythology'],
                'benefits' => ['Health & dental insurance', 'Flexible remote work options', 'Professional development budget', 'Gaming allowance', 'Annual studio retreat'],
                'posted' => '2 days ago',
                'expires' => '2024-03-15',
                'applicants' => 42,
                'featured' => true,
                'urgent' => true,
                'image' => 'https://images.unsplash.com/photo-1578662996442-48f60103fc96?ixlib=rb-1.2.1&auto=format&fit=crop&w=1200&q=80',
                'companyLogo' => 'mystic-realms.png',
                'companyDescription' => 'Mystic Realms Studio is a leading developer of fantasy RPG games, known for creating immersive worlds and memorable characters. Our team of passionate artists, writers, and developers work together to craft experiences that transport players to magical realms.',
                'color' => '#D4A045'
            ],
            [
                'id' => 2,
                'title' => 'World Building Specialist',
                'company' => 'Enchanted Worlds Inc.',
                'location' => 'Montreal, QC',
                'type' => 'Contract',
                'salary' => '$50 - $75/hour',
                'category' => 'Writing & Lore',
                'description' => 'Create immersive fantasy worlds with rich histories, cultures, and magical systems. Craft entire universes from scratch!',
                'detailedDescription' => '<p>As a World Building Specialist, you will be the architect of entire fantasy universes. Your work will form the foundation for games, novels, and multimedia projects that captivate audiences worldwide.</p>
                <p><strong>Key Responsibilities:</strong></p>
                <ul>
                    <li>Develop comprehensive world lore including history, geography, and cultures</li>
                    <li>Create magic systems and rules that are both imaginative and consistent</li>
                    <li>Design political systems, economies, and social structures</li>
                    <li>Collaborate with writers and designers to integrate world elements</li>
                    <li>Create detailed documentation and reference materials</li>
                </ul>',
                'requirements' => ['Degree in Creative Writing or related field', '5+ years worldbuilding experience', 'Published fantasy work preferred', 'Strong research skills', 'Excellent written communication'],
                'niceToHave' => ['Experience with interactive storytelling', 'Knowledge of mythology and folklore', 'Map-making skills', 'Game design experience'],
                'benefits' => ['Flexible schedule', 'Royalty participation', 'Conference attendance', 'Creative freedom', 'Remote work options'],
                'posted' => '1 week ago',
                'expires' => '2024-03-20',
                'applicants' => 28,
                'featured' => true,
                'urgent' => false,
                'image' => 'https://images.unsplash.com/photo-1519681393784-d120267933ba?ixlib=rb-1.2.1&auto=format&fit=crop&w=1200&q=80',
                'companyLogo' => 'enchanted-worlds.png',
                'companyDescription' => 'Enchanted Worlds Inc. specializes in creating rich, immersive fantasy settings for games, books, and film. Our worldbuilding has won multiple awards and our creations have captivated millions of fans worldwide.',
                'color' => '#B8A5F3'
            ],
            [
                'id' => 3,
                'title' => 'Magical Creature Designer',
                'company' => 'Dragonfire Arts',
                'location' => 'Vancouver, BC',
                'type' => 'Part-time',
                'salary' => '$45k - $60k CAD',
                'category' => 'Art & Design',
                'description' => 'Design unique magical creatures and beasts for our fantasy collectible series. Create dragons, unicorns, and mystical beings!',
                'detailedDescription' => '<p>Join Dragonfire Arts as a Magical Creature Designer and bring incredible beasts to life for our award-winning collectible series. Your designs will be transformed into physical sculptures and digital art that collectors treasure.</p>',
                'requirements' => ['Strong creature design portfolio', 'Digital art proficiency (Photoshop, Procreate)', 'Creativity and imagination', 'Knowledge of animal anatomy', 'Ability to work to specifications'],
                'niceToHave' => ['Sculpting experience', 'Knowledge of mythology', '3D modeling skills', 'Experience with collectibles industry'],
                'benefits' => ['Creative ownership', 'Royalties on successful designs', 'Studio space', 'Art supply budget', 'Flexible hours'],
                'posted' => '3 days ago',
                'expires' => '2024-03-18',
                'applicants' => 35,
                'featured' => false,
                'urgent' => false,
                'image' => 'https://images.unsplash.com/photo-1518709268805-4e9042af2176?ixlib=rb-1.2.1&auto=format&fit=crop&w=1200&q=80',
                'companyLogo' => 'dragonfire-arts.png',
                'companyDescription' => 'Dragonfire Arts creates premium fantasy collectibles that are cherished by fans around the world. Each piece is a work of art, meticulously designed and crafted.',
                'color' => '#955494'
            ],
            [
                'id' => 4,
                'title' => 'Fantasy UI/UX Designer',
                'company' => 'Arcane Interfaces',
                'location' => 'Toronto, ON',
                'type' => 'Full-time',
                'salary' => '$70k - $95k CAD',
                'category' => 'Design & UI',
                'description' => 'Design magical user interfaces for fantasy applications and games. Create spellbinding digital experiences!',
                'detailedDescription' => '<p>Design interfaces that feel magical while remaining intuitive and functional. Your work will define how users interact with our fantasy applications.</p>',
                'requirements' => ['UI/UX design portfolio', 'Figma/Adobe XD proficiency', 'Understanding of fantasy aesthetics', 'Mobile and web design experience', 'User research skills'],
                'niceToHave' => ['Animation skills (After Effects)', 'Front-end development knowledge', 'Game UI experience', 'Icon design expertise'],
                'benefits' => ['Comprehensive benefits', 'Latest tech equipment', 'Conference budget', 'Remote work friendly', 'Stock options'],
                'posted' => '5 days ago',
                'expires' => '2024-03-22',
                'applicants' => 19,
                'featured' => false,
                'urgent' => true,
                'image' => 'https://images.unsplash.com/photo-1541961017774-22349e4a1262?ixlib=rb-1.2.1&auto=format&fit=crop&w=1200&q=80',
                'companyLogo' => 'arcane-interfaces.png',
                'companyDescription' => 'Arcane Interfaces specializes in creating beautiful, functional interfaces for fantasy-themed applications, games, and websites. We believe technology should feel magical.',
                'color' => '#5CDB95'
            ],
            [
                'id' => 5,
                'title' => '3D Fantasy Modeler',
                'company' => 'Ethereal Creations',
                'location' => 'Remote / Worldwide',
                'type' => 'Freelance',
                'salary' => 'Project-based',
                'category' => '3D & Modeling',
                'description' => 'Create 3D models of fantasy weapons, armor, and magical artifacts. Bring magical items to virtual life!',
                'detailedDescription' => '<p>Create detailed 3D models of fantasy items for games, VR experiences, and digital art. Your models will be the foundation for immersive fantasy worlds.</p>',
                'requirements' => ['Blender/Maya experience', 'Texturing and UV mapping skills', 'Fantasy art portfolio', '3D modeling expertise', 'Attention to detail'],
                'niceToHave' => ['Substance Painter experience', 'Rigging knowledge', 'Real-time rendering experience', 'Game engine knowledge (Unity/Unreal)'],
                'benefits' => ['Flexible project selection', 'High hourly rates', 'International client base', 'Skill development opportunities', 'Creative freedom'],
                'posted' => '2 weeks ago',
                'expires' => '2024-03-25',
                'applicants' => 31,
                'featured' => true,
                'urgent' => false,
                'image' => 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?ixlib=rb-1.2.1&auto=format&fit=crop&w=1200&q=80',
                'companyLogo' => 'ethereal-creations.png',
                'companyDescription' => 'Ethereal Creations connects talented 3D artists with clients in the fantasy industry. We work on projects ranging from indie games to major studio productions.',
                'color' => '#3498db'
            ],
            [
                'id' => 6,
                'title' => 'Fantasy Illustrator',
                'company' => 'Celestial Arts Collective',
                'location' => 'Remote',
                'type' => 'Contract',
                'salary' => '$40 - $65/hour',
                'category' => 'Art & Design',
                'description' => 'Create breathtaking fantasy illustrations for book covers and digital publications. Paint worlds of wonder!',
                'detailedDescription' => '<p>Illustrate stunning fantasy scenes for book covers, games, and digital media. Your art will be the first thing readers see and will set the tone for entire worlds.</p>',
                'requirements' => ['Strong illustration portfolio', 'Digital painting skills', 'Ability to meet deadlines', 'Creative vision and storytelling', 'Client communication skills'],
                'niceToHave' => ['Traditional painting skills', 'Print production knowledge', 'Social media presence', 'Licensing experience'],
                'benefits' => ['Creative control', 'High visibility projects', 'Network of artists', 'Skill sharing sessions', 'Flexible scheduling'],
                'posted' => '4 days ago',
                'expires' => '2024-03-19',
                'applicants' => 47,
                'featured' => false,
                'urgent' => false,
                'image' => 'https://images.unsplash.com/photo-1513360371669-4adf3dd7dff8?ixlib=rb-1.2.1&auto=format&fit=crop&w=1200&q=80',
                'companyLogo' => 'celestial-arts.png',
                'companyDescription' => 'Celestial Arts Collective is a group of fantasy illustrators creating artwork for major publishers and independent authors. We celebrate imagination and artistic excellence.',
                'color' => '#C79488'
            ]
        ];
    }
}