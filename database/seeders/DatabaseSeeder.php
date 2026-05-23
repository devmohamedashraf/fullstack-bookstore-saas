<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database with real books.
     */
    public function run(): void
    {
        // 1. Create Default Admin User
        $admin = User::firstOrCreate(
            ['email' => 'john@doe.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('0123456789'),
                'is_admin' => true,
            ]
        );

        // 2. Clear existing books to seed clean, realistic records
        Book::query()->delete();

        // 3. Perfect hand-picked real-world, high-value developer/architect publications
        $realBooks = [
            [
                'title' => 'Designing Data-Intensive Applications',
                'slug' => 'designing-data-intensive-applications',
                'author' => 'Martin Kleppmann',
                'description' => 'The definitive guide to understanding the systems design patterns that power modern high-scale applications. Dive deep into replication, partitioning, transactions, consensus, batch processing, and stream processing. Essential reading for system architects, principal engineers, and backend developers scaling databases.',
                'price' => 39.99,
            ],
            [
                'title' => 'Refactoring: Improving the Design of Existing Code',
                'slug' => 'refactoring-improving-the-design-of-existing-code',
                'author' => 'Martin Fowler',
                'description' => 'A classic handbook on software design. Learn how to identify code smells, restructure legacy systems safely without changing behavior, and apply step-by-step refactoring patterns. Covers clean coding principles, decomposition, composing methods, and moving features between objects to build highly maintainable software.',
                'price' => 29.99,
            ],
            [
                'title' => 'Clean Code: A Handbook of Agile Software Craftsmanship',
                'slug' => 'clean-code-a-handbook-of-agile-software-craftsmanship',
                'author' => 'Robert C. Martin',
                'description' => 'Even bad code can function. But if code isn\'t clean, it can bring a development organization to its knees. Master clean naming, functions, objects, data structures, error handling, formatting, and unit testing. Build systems with craftsmanship and elegance that last years in production.',
                'price' => 24.99,
            ],
            [
                'title' => 'Patterns of Enterprise Application Architecture',
                'slug' => 'patterns-of-enterprise-application-architecture',
                'author' => 'Martin Fowler',
                'description' => 'The ultimate reference for constructing solid enterprise systems. Detail-rich architectural guide mapping out common solutions to complex data representation, concurrency, session states, and distribution. Includes structural patterns, data source architectural patterns, and object-relational mapping designs.',
                'price' => 49.99,
            ],
            [
                'title' => 'Laravel Queues in Action',
                'slug' => 'laravel-queues-in-action',
                'author' => 'Mohamed Said',
                'description' => 'Unlock the full potential of Laravel\'s queue system. Discover how to handle high-traffic workloads, manage complex multi-step asynchronous processes, configure rate limits, design circuit breakers, and implement robust failure recovery. Learn real-world backend architectural secrets from a core Laravel developer.',
                'price' => 19.99,
            ],
            [
                'title' => 'Architecture Patterns with Python',
                'slug' => 'architecture-patterns-with-python',
                'author' => 'Harry Percival & Bob Gregory',
                'description' => 'A practical guide to building robust, domain-driven systems in modern software. Explores Domain-Driven Design (DDD), Repository Pattern, Service Layer, Unit of Work, and Event-Driven Architectures. Perfect for developers moving away from simplistic active-record scripts to enterprise-grade architectures.',
                'price' => 34.99,
            ],
            [
                'title' => 'Domain-Driven Design: Tackling Complexity in Software',
                'slug' => 'domain-driven-design-tackling-complexity-in-the-heart-of-software',
                'author' => 'Eric Evans',
                'description' => 'The seminal blueprint for designing software based on domain models. Learn how to structure complex models, establish bounded contexts, build ubiquitous languages, and design aggregates, entities, and value objects. Align technical software implementation with business strategic goals.',
                'price' => 44.99,
            ],
            [
                'title' => 'Working Effectively with Legacy Code',
                'slug' => 'working-effectively-with-legacy-code',
                'author' => 'Michael Feathers',
                'description' => 'Practical strategies for working with and modifying large, untested codebases. Learn how to introduce seam points to isolate dependencies, write test harnesses for legacy structures, break tight coupling, and add new features safely without breaking existing business-critical flows.',
                'price' => 32.99,
            ],
            [
                'title' => 'Kubernetes up and Running',
                'slug' => 'kubernetes-up-and-running',
                'author' => 'Kelsey Hightower',
                'description' => 'Learn how to build, deploy, and scale containerized production applications using Kubernetes. Explores pods, services, replica sets, deployments, ingress controllers, persistent storage, and cluster administration. Complete with real-world deployment patterns and cloud-native architecture best practices.',
                'price' => 27.99,
            ],
            [
                'title' => 'The Pragmatic Programmer',
                'slug' => 'the-pragmatic-programmer',
                'author' => 'Andrew Hunt & David Thomas',
                'description' => 'A timeless collection of career advice, technical principles, and architectural wisdom. Covers software modularity, critical thinking, dry principles, prototyping, tracer bullets, refactoring, code aesthetics, and automation. Build a fulfilling career and write timeless, outstanding code.',
                'price' => 29.99,
            ],
        ];

        foreach ($realBooks as $bookData) {
            Book::create([
                'title' => $bookData['title'],
                'slug' => $bookData['slug'],
                'author' => $bookData['author'],
                'description' => $bookData['description'],
                'price' => $bookData['price'],
                'cover_image_path' => 'books/covers/'.$bookData['slug'].'.jpg',
                'private_file_path' => 'books/private/sample.pdf',
            ]);
        }

        // 4. Create customer users to associate with historical orders
        $customers = [$admin];
        $customerData = [
            ['name' => 'Taylor Otwell', 'email' => 'taylor@laravel.com'],
            ['name' => 'Jess Archer', 'email' => 'jess@laravel.com'],
            ['name' => 'Nuno Maduro', 'email' => 'nuno@laravel.com'],
            ['name' => 'Meryem Said', 'email' => 'meryem@example.com'],
            ['name' => 'Developer Friend', 'email' => 'dev@example.com'],
        ];

        foreach ($customerData as $data) {
            $customers[] = User::firstOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'password' => Hash::make('password'),
                    'is_admin' => false,
                ]
            );
        }

        // 5. Seed historical orders and order items
        OrderItem::query()->delete();
        Order::query()->delete();

        $books = Book::all();
        $statuses = ['completed', 'completed', 'completed', 'completed', 'pending', 'pending', 'cancelled'];

        for ($i = 0; $i < 35; $i++) {
            $user = $customers[array_rand($customers)];
            $orderDate = now()->subDays(rand(0, 180));

            // Randomly purchase 1 to 3 books
            $purchasedBooks = $books->random(rand(1, 3));

            $order = Order::create([
                'user_id' => $user->id,
                'stripe_checkout_session_id' => 'cs_test_'.Str::random(24),
                'stripe_payment_intent_id' => 'pi_test_'.Str::random(24),
                'status' => $statuses[array_rand($statuses)],
                'created_at' => $orderDate,
                'updated_at' => $orderDate,
            ]);

            foreach ($purchasedBooks as $book) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'book_id' => $book->id,
                    'price_at_purchase' => $book->price,
                    'created_at' => $orderDate,
                    'updated_at' => $orderDate,
                ]);
            }
        }
    }
}
