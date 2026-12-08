<?php
/**
 * Single source of truth for all portfolio content.
 *
 * Used twice:
 *   1. install.php  -> seeds the MySQL database
 *   2. includes/data.php -> graceful fallback if MySQL is offline
 *
 * If you prefer to edit content by hand (without the admin panel),
 * this is the file to touch — then re-run install.php or edit via admin.
 */

declare(strict_types=1);

return [

    'profile' => [
        'full_name'    => 'Abdul Wasay',
        'title'        => 'Full Stack Web Developer',
        'label'        => "HELLO, I'M",
        'intro'        => 'I build modern, responsive, and dynamic web applications using PHP, MySQL, JavaScript, and modern backend technologies.',
        'summary'      => "I am Abdul Wasay, an aspiring Full Stack Web Developer and an ADSE student at Aptech Learning.\n\nI enjoy developing interactive websites, backend systems, database-driven applications, and REST APIs.\n\nI have worked on multiple practical projects that helped me understand real-world development concepts, database management, authentication, and application architecture.\n\nMy focus is on writing clean code, solving problems, and continuously learning new technologies.",
        'about_intro'  => 'I am a passionate Full Stack Web Developer currently pursuing an Advanced Diploma in Software Engineering at Aptech Learning. I enjoy building modern, responsive, and database-driven web applications.',
        'email'        => 'aw3922179@gmail.com',
        'github'       => 'https://github.com/AbdulWasay-Software-Engineer',
        'github_user'  => 'AbdulWasay-Software-Engineer',
        'linkedin'     => 'https://www.linkedin.com/in/abdul-wasay-ali-390a80441/',
        'linkedin_user'=> 'Abdul Wasay Ali',
        'location'     => 'Karachi, Pakistan',
        'education'    => 'ADSE',
        'institute'    => 'Aptech Learning',
        'semester'     => 'Semester 4',
        'specialization' => 'Full Stack Web Development',
        'availability' => 'Open to internships & freelance projects',
        'photo'        => 'assets/images/profile.png',
        'roles'        => ['PHP Developer', 'MySQL Developer', 'Backend Developer', 'Web Application Developer'],
    ],

    'skills' => [
        ['category' => 'Frontend Development', 'icon' => 'fa-solid fa-code', 'items' => 'HTML5, CSS3, JavaScript, Bootstrap 5, Responsive Web Design, Font Awesome'],
        ['category' => 'Backend Development',  'icon' => 'fa-solid fa-server', 'items' => 'PHP, Core PHP, Node.js, Express.js, REST APIs'],
        ['category' => 'Database',             'icon' => 'fa-solid fa-database', 'items' => 'MySQL, MongoDB, SQL'],
        ['category' => 'Development Tools',    'icon' => 'fa-solid fa-screwdriver-wrench', 'items' => 'Visual Studio Code, Git, GitHub, Postman, XAMPP, MongoDB Atlas'],
        ['category' => 'Additional Learning',  'icon' => 'fa-solid fa-graduation-cap', 'items' => 'Laravel'],
        ['category' => 'AI Tools',             'icon' => 'fa-solid fa-robot', 'items' => 'ChatGPT, DeepSeek, Antigravity, Amazon Q, OpenCode, WorkBuddy'],
    ],

    'services' => [
        ['icon' => 'fa-solid fa-code',              'title' => 'Frontend Development',          'description' => 'Creating responsive, modern, and user-friendly website interfaces.'],
        ['icon' => 'fa-solid fa-server',            'title' => 'Backend Development',           'description' => 'Building dynamic backend functionality using PHP and Node.js.'],
        ['icon' => 'fa-solid fa-database',          'title' => 'Database Development',          'description' => 'Designing and managing relational databases using MySQL.'],
        ['icon' => 'fa-solid fa-plug-circle-bolt',  'title' => 'API Development',               'description' => 'Developing RESTful APIs using Node.js and Express.js.'],
        ['icon' => 'fa-solid fa-laptop-code',       'title' => 'Web Application Development',   'description' => 'Building complete database-driven web applications.'],
        ['icon' => 'fa-solid fa-screwdriver-wrench','title' => 'Website Maintenance',           'description' => 'Improving, maintaining, and fixing website functionality.'],
    ],

    'projects' => [
        [
            'title'       => 'Courier Management System',
            'slug'        => 'courier-management-system',
            'description' => 'A courier management application that allows users to manage courier bookings, track shipments, and manage delivery services.',
            'tech'        => 'PHP, MySQL, HTML, CSS, JavaScript',
            'features'    => "Courier booking management\nTracking number generation\nShipment tracking\nStandard, Express, and Overnight services\nAdmin and staff functionality",
            'image'       => 'assets/images/projects/courier.svg',
            'live_url'    => null,
            'github_url'  => null,
            'featured'    => 1,
        ],
        [
            'title'       => 'Learning Management System (LMS)',
            'slug'        => 'learning-management-system',
            'description' => 'A learning management platform that allows users to register, log in, browse courses, enroll in courses, access learning materials, and attempt quizzes.',
            'tech'        => 'PHP, MySQL, HTML, CSS, JavaScript',
            'features'    => "User authentication\nCourse management\nCourse enrollment\nVideo and notes\nQuiz functionality",
            'image'       => 'assets/images/projects/lms.svg',
            'live_url'    => null,
            'github_url'  => null,
            'featured'    => 1,
        ],
        [
            'title'       => 'Wings of Wisdom (NobelVision)',
            'slug'        => 'wings-of-wisdom',
            'description' => 'An educational website providing information about Nobel Prize history, categories, winners, and achievements.',
            'tech'        => 'HTML5, CSS3, JavaScript, Bootstrap 5, Font Awesome',
            'features'    => "Responsive interface\nNobel Prize information\nWinners from 2015-2024\nSearch functionality\nCategory filters\nYear filters",
            'image'       => 'assets/images/projects/wings.svg',
            'live_url'    => 'https://wingsofwisdom-e-project.netlify.app',
            'github_url'  => null,
            'featured'    => 1,
        ],
        [
            'title'       => 'TaskFlow API',
            'slug'        => 'taskflow-api',
            'description' => 'A RESTful task management API developed as part of practical backend development internship tasks.',
            'tech'        => 'Node.js, Express.js, MongoDB, JWT, Multer, Nodemailer',
            'features'    => "User authentication\nJWT authorization\nRole-based access control\nTask CRUD operations\nPagination and search\nImage uploads\nWelcome email integration\nSecurity middleware\nAPI rate limiting",
            'image'       => 'assets/images/projects/taskflow.svg',
            'live_url'    => null,
            'github_url'  => 'https://github.com/AbdulWasay-Software-Engineer/taskflow-api',
            'featured'    => 1,
        ],
    ],

    'experience' => [
        [
            'organization' => 'InternDom',
            'position'     => 'Backend Development Intern',
            'program'      => '1-Month Practical Internship',
            'description'  => 'Selected for a one-month practical internship in Backend Development, focused on developing backend programming skills and building practical projects.',
            'technologies' => 'Node.js, Express.js, MongoDB, REST APIs',
        ],
    ],

    'education' => [
        [
            'degree'      => 'Advanced Diploma in Software Engineering (ADSE)',
            'institute'   => 'Aptech Learning',
            'semester'    => 'Semester 4',
            'description' => 'Currently pursuing software engineering education with a focus on programming, web development, databases, and application development.',
        ],
    ],
];
