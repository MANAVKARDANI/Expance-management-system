<?php
require_once 'includes/header.php';
require_once 'includes/navbar.php';
?>

<div class="bg-white py-16 sm:py-24 flex-grow">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="lg:text-center">
            <h2 class="text-base text-gray-600 font-semibold tracking-wide uppercase">About Us</h2>
            <p class="mt-2 text-3xl leading-8 font-extrabold tracking-tight text-gray-900 sm:text-4xl text-center">
                Empowering Businesses to Grow
            </p>
            <p class="mt-4 max-w-2xl text-xl text-gray-500 lg:mx-auto text-center">
                We built this Expense Management System to simplify the tedious task of corporate expense tracking, enabling both employees and finance teams to focus on what matters most.
            </p>
        </div>

        <div class="mt-20">
            <div class="flex flex-col lg:flex-row items-center">
                <div class="lg:w-1/2 lg:pr-10 mb-10 lg:mb-0">
                    <img class="rounded-lg shadow-xl" src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80" alt="Team working">
                </div>
                <div class="lg:w-1/2">
                    <h3 class="text-2xl font-extrabold text-gray-900 tracking-tight sm:text-3xl mb-4">Our Mission</h3>
                    <p class="text-lg text-gray-500 mb-6">
                        Our mission is to provide lightweight, user-friendly, and powerful tools that make financial administration purely effortless. We believe that tracking receipts and getting reimbursed shouldn't take longer than the actual business trip.
                    </p>
                    <ul class="space-y-4">
                        <li class="flex items-center">
                            <svg class="h-6 w-6 text-green-500 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            <span class="text-gray-700">Transparency in accounting</span>
                        </li>
                        <li class="flex items-center">
                            <svg class="h-6 w-6 text-green-500 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            <span class="text-gray-700">Speedy reimbursements</span>
                        </li>
                        <li class="flex items-center">
                            <svg class="h-6 w-6 text-green-500 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            <span class="text-gray-700">Digital record keeping</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
