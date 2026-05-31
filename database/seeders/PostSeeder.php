<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Post;
use App\Models\Category;
use App\Models\User;
use Illuminate\Support\Carbon;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $user = User::first();
        if (!$user) return;

        $mathCat = Category::where('name', 'math')->first();
        if ($mathCat) {
            Post::updateOrCreate(
                ['title' => 'Understanding Calculus Basics'],
                [
                    'pbody' => 'Calculus is a branch of mathematics that focuses on limits, functions, derivatives, integrals, and infinite series. This post will help you understand the core concepts of derivatives and how they represent rates of change.',
                    'fr_user_id' => $user->id,
                    'fr_category_id' => $mathCat->id,
                    'status' => 1,
                    'views' => 10,
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now()
                ]
            );

            Post::updateOrCreate(
                ['title' => 'Linear Algebra in Real Life'],
                [
                    'pbody' => 'Linear algebra is not just about solving equations; it’s about understanding transformations in vector spaces. From computer graphics to search engine algorithms, linear algebra is everywhere.',
                    'fr_user_id' => $user->id,
                    'fr_category_id' => $mathCat->id,
                    'status' => 1,
                    'views' => 25,
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now()
                ]
            );
        }

        $programmingCat = Category::where('name', 'programming')->first();
        if ($programmingCat) {
            Post::updateOrCreate(
                ['title' => 'Getting Started with Laravel'],
                [
                    'pbody' => 'Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel attempts to take the pain out of development by easing common tasks used in the majority of web projects.',
                    'fr_user_id' => $user->id,
                    'fr_category_id' => $programmingCat->id,
                    'status' => 1,
                    'views' => 50,
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now()
                ]
            );

            Post::updateOrCreate(
                ['title' => 'Mastering JavaScript Closures'],
                [
                    'pbody' => 'A closure is the combination of a function bundled together (enclosed) with references to its surrounding state (the lexical environment). In other words, a closure gives you access to an outer function\'s scope from an inner function.',
                    'fr_user_id' => $user->id,
                    'fr_category_id' => $programmingCat->id,
                    'status' => 1,
                    'views' => 35,
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now()
                ]
            );
        }

        $physicsCat = Category::where('name', 'physics')->first();
        if ($physicsCat) {
            Post::updateOrCreate(
                ['title' => 'Introduction to Quantum Mechanics'],
                [
                    'pbody' => 'Quantum mechanics is a fundamental theory in physics that provides a description of the physical properties of nature at the scale of atoms and subatomic particles. It is the foundation of all quantum physics including quantum chemistry, quantum field theory, quantum technology, and quantum information science.',
                    'fr_user_id' => $user->id,
                    'fr_category_id' => $physicsCat->id,
                    'status' => 1,
                    'views' => 85,
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now()
                ]
            );

            Post::updateOrCreate(
                ['title' => 'Newton\'s Laws of Motion'],
                [
                    'pbody' => 'Newton\'s laws of motion are three physical laws that, together, laid the foundation for classical mechanics. They describe the relationship between a body and the forces acting upon it, and its motion in response to those forces.',
                    'fr_user_id' => $user->id,
                    'fr_category_id' => $physicsCat->id,
                    'status' => 1,
                    'views' => 42,
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now()
                ]
            );
        }

        $historyCat = Category::where('name', 'history')->first();
        if ($historyCat) {
            Post::updateOrCreate(
                ['title' => 'The Industrial Revolution'],
                [
                    'pbody' => 'The Industrial Revolution was the transition to new manufacturing processes in Great Britain, continental Europe, and the United States, in the period from about 1760 to sometime between 1820 and 1840.',
                    'fr_user_id' => $user->id,
                    'fr_category_id' => $historyCat->id,
                    'status' => 1,
                    'views' => 30,
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now()
                ]
            );
        }

        $economicsCat = Category::where('name', 'economics')->first();
        if ($economicsCat) {
            Post::updateOrCreate(
                ['title' => 'Basics of Microeconomics'],
                [
                    'pbody' => 'Microeconomics is a branch of main-stream economics that studies the behavior of individuals and firms in making decisions regarding the allocation of scarce resources and the interactions among these individuals and firms.',
                    'fr_user_id' => $user->id,
                    'fr_category_id' => $economicsCat->id,
                    'status' => 1,
                    'views' => 12,
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now()
                ]
            );

            Post::updateOrCreate(
                ['title' => 'The Principle of Supply and Demand'],
                [
                    'pbody' => 'In microeconomics, supply and demand is an economic model of price determination in a market. It postulates that, holding all else equal, in a competitive market, the unit price for a particular good, or other traded item such as labor or liquid financial assets, will vary until it settles at a point where the quantity demanded will equal the quantity supplied.',
                    'fr_user_id' => $user->id,
                    'fr_category_id' => $economicsCat->id,
                    'status' => 1,
                    'views' => 45,
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now()
                ]
            );
        }

        $chemistryCat = Category::where('name', 'chemistry')->first();
        if ($chemistryCat) {
            Post::updateOrCreate(
                ['title' => 'The Periodic Table Explained'],
                [
                    'pbody' => 'The periodic table, also known as the periodic table of elements, is a tabular display of the chemical elements, which are arranged by atomic number, electron configuration, and recurring chemical properties.',
                    'fr_user_id' => $user->id,
                    'fr_category_id' => $chemistryCat->id,
                    'status' => 1,
                    'views' => 65,
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now()
                ]
            );

            Post::updateOrCreate(
                ['title' => 'Chemical Bonding Basics'],
                [
                    'pbody' => 'Chemical bonding is a lasting attraction between atoms, ions or molecules that enables the formation of chemical compounds. The bond may result from the electrostatic force of attraction between oppositely charged ions as in ionic bonds or through the sharing of electrons as in covalent bonds.',
                    'fr_user_id' => $user->id,
                    'fr_category_id' => $chemistryCat->id,
                    'status' => 1,
                    'views' => 38,
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now()
                ]
            );
        }

        $biologyCat = Category::where('name', 'biology')->first();
        if ($biologyCat) {
            Post::updateOrCreate(
                ['title' => 'Cell Structure and Function'],
                [
                    'pbody' => 'The cell is the basic structural, functional, and biological unit of all known organisms. A cell is the smallest unit of life. Cells are often called the "building blocks of life".',
                    'fr_user_id' => $user->id,
                    'fr_category_id' => $biologyCat->id,
                    'status' => 1,
                    'views' => 22,
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now()
                ]
            );

            Post::updateOrCreate(
                ['title' => 'Introduction to DNA and RNA'],
                [
                    'pbody' => 'Nucleic acids are the biopolymers, or large biomolecules, essential to all known forms of life. Deoxyribonucleic acid (DNA) and ribonucleic acid (RNA) are two types of nucleic acids that carry genetic information.',
                    'fr_user_id' => $user->id,
                    'fr_category_id' => $biologyCat->id,
                    'status' => 1,
                    'views' => 60,
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now()
                ]
            );
        }

        $gkCat = Category::where('name', 'gk')->first();
        if ($gkCat) {
            Post::updateOrCreate(
                ['title' => 'World Geography Trivia'],
                [
                    'pbody' => 'Did you know that the Nile is the longest river in the world? Or that Asia is the largest continent? This post covers some interesting facts about our world.',
                    'fr_user_id' => $user->id,
                    'fr_category_id' => $gkCat->id,
                    'status' => 1,
                    'views' => 105,
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now()
                ]
            );

            Post::updateOrCreate(
                ['title' => 'Inventions that Changed the World'],
                [
                    'pbody' => 'From the wheel to the internet, human history is marked by incredible inventions. This post explores the top 5 inventions that had the biggest impact on civilization.',
                    'fr_user_id' => $user->id,
                    'fr_category_id' => $gkCat->id,
                    'status' => 1,
                    'views' => 78,
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now()
                ]
            );
        }

        $examPrepCat = Category::where('name', 'exam-prep')->first();
        if ($examPrepCat) {
            Post::updateOrCreate(
                ['title' => 'Sample Mathematics Exam Paper'],
                [
                    'pbody' => 'Download and practice this sample mathematics exam paper. It covers advanced calculus, algebra, and geometry problems that are common in final exams.',
                    'fr_user_id' => $user->id,
                    'fr_category_id' => $examPrepCat->id,
                    'status' => 1,
                    'views' => 120,
                    'image' => 'math_exam.png',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now()
                ]
            );

            Post::updateOrCreate(
                ['title' => 'Past Physics Final Exam'],
                [
                    'pbody' => 'Review the questions from last year\'s physics final. Pay close attention to the mechanics and electromagnetism sections, as they often carry the most weight.',
                    'fr_user_id' => $user->id,
                    'fr_category_id' => $examPrepCat->id,
                    'status' => 1,
                    'views' => 180,
                    'image' => 'physics_exam.png',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now()
                ]
            );
        }

        $gkCat2 = Category::where('name', 'general-knowledge')->first();
        if ($gkCat2) {
            Post::updateOrCreate(
                ['title' => 'Fundamental Facts About Science'],
                [
                    'pbody' => 'Science is a systematic enterprise that builds and organizes knowledge in the form of testable explanations and predictions about the universe.',
                    'fr_user_id' => $user->id,
                    'fr_category_id' => $gkCat2->id,
                    'status' => 1,
                    'views' => 120,
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now()
                ]
            );
        }
        $blogCat = Category::where('name', 'blogs')->first();
        if ($blogCat) {
            Post::updateOrCreate(
                ['title' => 'The Future of Online Learning'],
                [
                    'pbody' => 'Online learning is no longer just a luxury; it\'s a necessity. This blog post explores how digital platforms like ours are shaping the future of education for students worldwide.',
                    'fr_user_id' => $user->id,
                    'fr_category_id' => $blogCat->id,
                    'status' => 1,
                    'views' => 210,
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now()
                ]
            );

            Post::updateOrCreate(
                ['title' => 'Why Community Collaboration Matters'],
                [
                    'pbody' => 'Students who help other students learn faster and better. We explore the psychology behind peer-to-peer learning and why sharing is the best way to master any subject.',
                    'fr_user_id' => $user->id,
                    'fr_category_id' => $blogCat->id,
                    'status' => 1,
                    'views' => 145,
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now()
                ]
            );
        }
    }
}
