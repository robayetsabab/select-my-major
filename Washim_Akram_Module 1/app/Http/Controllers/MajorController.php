<?php

namespace App\Http\Controllers;

use App\Models\Major;

class MajorController extends Controller
{
    public function index()
    {
        $majors = Major::all();

        return view('majors.index', compact('majors'));
    }

    public function show($slug)
    {
        $major = Major::where('slug', $slug)->firstOrFail();

        $data = [

            // Cyber Security
            'cyber-security' => [
                'skills' => [
                    'Computer Networking',
                    'Linux Fundamentals',
                    'Basic Programming',
                    'Network Security',
                    'Problem Solving',
                ],

                'prerequisites' => [
                    'Basic Computer Knowledge',
                    'Basic Networking Knowledge',
                    'Interest in Cyber Security',
                ],

                'courses' => [
                    'Introduction to Cyber Security',
                    'Computer Networking',
                    'Linux Fundamentals',
                    'Ethical Hacking Fundamentals',
                ],

                'roadmap' => [
                    [
                        'title' => 'Step 1: Computer Fundamentals',
                        'description' => 'Learn computer hardware, software, operating systems and basic computer concepts.',
                        'duration' => '2 Weeks',
                    ],
                    [
                        'title' => 'Step 2: Computer Networking',
                        'description' => 'Understand IP addresses, DNS, HTTP, routers, switches and basic networking concepts.',
                        'duration' => '4 Weeks',
                    ],
                    [
                        'title' => 'Step 3: Linux Fundamentals',
                        'description' => 'Learn Linux commands, file management, permissions and terminal usage.',
                        'duration' => '3 Weeks',
                    ],
                    [
                        'title' => 'Step 4: Security Fundamentals',
                        'description' => 'Study authentication, encryption, access control and common security concepts.',
                        'duration' => '4 Weeks',
                    ],
                    [
                        'title' => 'Step 5: Practical Learning',
                        'description' => 'Practice defensive security concepts using authorized learning labs and beginner exercises.',
                        'duration' => '5 Weeks',
                    ],
                ],

                'job_market' => 'Cyber Security professionals work in security teams, IT companies, banks, and technology organizations in Bangladesh and internationally.',

                'salary_bd' => 'Indicative entry-level salary: BDT 25,000–50,000 per month. Salary varies by skills, experience and organization.',

                'salary_international' => 'International salary varies widely by country and experience. In the United States, Information Security Analysts had a median annual wage of about $124,910 in May 2024.',

                'industries' => [
                    'Banking and Financial Services',
                    'IT and Software Companies',
                    'Telecommunication',
                    'Government and Technology Organizations',
                ],

                'career_roles' => [
                    'Cyber Security Analyst',
                    'Security Engineer',
                    'SOC Analyst',
                    'Information Security Specialist',
                ],
            ],

            // Robotics
            'robotics' => [
                'skills' => [
                    'Basic Programming',
                    'Mathematics',
                    'Electronics',
                    'Problem Solving',
                ],

                'prerequisites' => [
                    'Basic Mathematics',
                    'Basic Physics',
                    'Interest in Technology',
                ],

                'courses' => [
                    'Introduction to Robotics',
                    'Programming Fundamentals',
                    'Electronics',
                    'Control Systems',
                ],

                'roadmap' => [
                    [
                        'title' => 'Step 1: Mathematics and Physics',
                        'description' => 'Learn basic algebra, geometry, motion, force and other physics concepts.',
                        'duration' => '4 Weeks',
                    ],
                    [
                        'title' => 'Step 2: Programming Fundamentals',
                        'description' => 'Learn programming logic, variables, conditions, loops and functions.',
                        'duration' => '4 Weeks',
                    ],
                    [
                        'title' => 'Step 3: Basic Electronics',
                        'description' => 'Understand voltage, current, circuits and basic electronic components.',
                        'duration' => '3 Weeks',
                    ],
                    [
                        'title' => 'Step 4: Sensors and Motors',
                        'description' => 'Learn how sensors collect information and motors create movement in robotic systems.',
                        'duration' => '4 Weeks',
                    ],
                    [
                        'title' => 'Step 5: Beginner Robotics Projects',
                        'description' => 'Apply your knowledge by planning and building simple educational robotics projects.',
                        'duration' => '5 Weeks',
                    ],
                ],

                'job_market' => 'Robotics opportunities are available in automation, manufacturing, research, and technology industries internationally. Opportunities in Bangladesh are developing.',

                'salary_bd' => 'Indicative entry-level salary: BDT 25,000–50,000 per month. Actual salary depends on the employer and technical skills.',

                'salary_international' => 'International salary varies by country and specialization. Robotics engineering roles in the United States can offer roughly $70,000–120,000 per year.',

                'industries' => [
                    'Manufacturing',
                    'Automation',
                    'Research and Development',
                    'Healthcare Technology',
                ],

                'career_roles' => [
                    'Robotics Engineer',
                    'Automation Engineer',
                    'Robotics Researcher',
                    'Embedded Systems Engineer',
                ],
            ],

            // Software Testing
            'software-testing' => [
                'skills' => [
                    'Attention to Detail',
                    'Analytical Thinking',
                    'Problem Solving',
                    'Basic Programming',
                    'Communication',
                ],

                'prerequisites' => [
                    'Basic Computer Knowledge',
                    'Understanding of Software',
                    'Logical Thinking',
                ],

                'courses' => [
                    'Software Testing Fundamentals',
                    'Manual Testing',
                    'Automation Testing',
                    'Software Quality Assurance',
                ],

                'roadmap' => [
                    [
                        'title' => 'Step 1: Software Development Basics',
                        'description' => 'Understand software applications, development processes and the software development life cycle.',
                        'duration' => '2 Weeks',
                    ],
                    [
                        'title' => 'Step 2: Manual Testing',
                        'description' => 'Learn testing principles, testing types and how to check software functionality.',
                        'duration' => '3 Weeks',
                    ],
                    [
                        'title' => 'Step 3: Test Case Writing',
                        'description' => 'Practice creating test cases, test scenarios and test plans.',
                        'duration' => '3 Weeks',
                    ],
                    [
                        'title' => 'Step 4: Bug Reporting',
                        'description' => 'Learn how to identify, document and track software defects.',
                        'duration' => '2 Weeks',
                    ],
                    [
                        'title' => 'Step 5: Automation Testing',
                        'description' => 'Explore automation testing concepts and beginner tools used in software quality assurance.',
                        'duration' => '5 Weeks',
                    ],
                ],

                'job_market' => 'Software testing professionals work in software companies, IT services, banking, and technology organizations in Bangladesh and internationally.',

                'salary_bd' => 'Indicative entry-level salary: BDT 25,000–45,000 per month. Automation testing skills may improve earning opportunities.',

                'salary_international' => 'International salary varies by country and experience. In the United States, software QA analysts and testers had a median annual wage of about $102,610 in May 2024.',

                'industries' => [
                    'Software Development',
                    'IT Services',
                    'Banking',
                    'E-commerce',
                ],

                'career_roles' => [
                    'Software Tester',
                    'QA Engineer',
                    'Automation Test Engineer',
                    'Software Quality Analyst',
                ],
            ],

            // Data Science
            'data-science' => [
                'skills' => [
                    'Statistics',
                    'Mathematics',
                    'Python Programming',
                    'Data Analysis',
                    'Problem Solving',
                ],

                'prerequisites' => [
                    'Basic Mathematics',
                    'Basic Statistics',
                    'Interest in Data Analysis',
                ],

                'courses' => [
                    'Python Programming',
                    'Statistics',
                    'Data Analysis',
                    'Machine Learning Fundamentals',
                ],

                'roadmap' => [
                    [
                        'title' => 'Step 1: Mathematics and Statistics',
                        'description' => 'Learn basic algebra, probability, descriptive statistics and data interpretation.',
                        'duration' => '4 Weeks',
                    ],
                    [
                        'title' => 'Step 2: Python Programming',
                        'description' => 'Learn Python syntax, variables, conditions, loops, functions and basic libraries.',
                        'duration' => '5 Weeks',
                    ],
                    [
                        'title' => 'Step 3: Data Analysis',
                        'description' => 'Learn data cleaning, data manipulation and analysis using beginner-friendly tools.',
                        'duration' => '4 Weeks',
                    ],
                    [
                        'title' => 'Step 4: Data Visualization',
                        'description' => 'Create charts and graphs to understand and communicate data insights.',
                        'duration' => '3 Weeks',
                    ],
                    [
                        'title' => 'Step 5: Machine Learning Fundamentals',
                        'description' => 'Understand basic machine learning concepts and explore simple beginner projects.',
                        'duration' => '5 Weeks',
                    ],
                ],

                'job_market' => 'Data Science professionals work in technology, finance, healthcare, research, and business analytics in Bangladesh and internationally.',

                'salary_bd' => 'Indicative entry-level salary: BDT 30,000–60,000 per month. Salary depends on analytical skills, experience and employer.',

                'salary_international' => 'International salary varies by country and experience. In the United States, Data Scientists had a median annual wage of about $112,590 in May 2024.',

                'industries' => [
                    'Banking and Finance',
                    'Healthcare',
                    'E-commerce',
                    'Technology and Research',
                ],

                'career_roles' => [
                    'Data Scientist',
                    'Data Analyst',
                    'Machine Learning Engineer',
                    'Business Intelligence Analyst',
                ],
            ],
        ];

        $details = $data[$slug] ?? abort(404);

        return view('majors.show', compact('major', 'details'));
    }
}
