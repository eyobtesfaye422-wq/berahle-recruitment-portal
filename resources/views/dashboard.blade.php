[06-12-2026 18:45] EYOB Tesfaye: <x-app-layout>

    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-2xl text-gray-800">
                Berahle Recruitment Management
            </h2>
            <span class="text-sm text-gray-500">
                Administrator Dashboard
            </span>
        </div>
    </x-slot>

    <div class="py-8 bg-gray-100 min-h-screen">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Welcome -->
            <div class="bg-white rounded-xl shadow p-6 mb-8">
                <h1 class="text-2xl font-bold text-gray-800">
                    Welcome, {{ Auth::user()->name }}!
                </h1>

                <p class="text-gray-500 mt-2">
                    Welcome to Berahle District Recruitment
                    Management Information System.
                </p>
            </div>

            <!-- Statistics -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

                <div class="bg-white p-6 rounded-xl shadow">
                    <p class="text-gray-500">Total Vacancies</p>
                    <h2 class="text-4xl font-bold text-blue-600 mt-3">0</h2>
                    <p class="text-sm text-gray-400 mt-2">
                        Published job positions
                    </p>
                </div>

                <div class="bg-white p-6 rounded-xl shadow">
                    <p class="text-gray-500">Total Applicants</p>
                    <h2 class="text-4xl font-bold text-green-600 mt-3">0</h2>
                    <p class="text-sm text-gray-400 mt-2">
                        Registered candidates
                    </p>
                </div>

                <div class="bg-white p-6 rounded-xl shadow">
                    <p class="text-gray-500">Shortlisted</p>
                    <h2 class="text-4xl font-bold text-purple-600 mt-3">0</h2>
                    <p class="text-sm text-gray-400 mt-2">
                        Qualified candidates
                    </p>
                </div>

                <div class="bg-white p-6 rounded-xl shadow">
                    <p class="text-gray-500">Pending Applications</p>
                    <h2 class="text-4xl font-bold text-orange-500 mt-3">0</h2>
                    <p class="text-sm text-gray-400 mt-2">
                        Awaiting review
                    </p>
                </div>

            </div>

            <!-- Management -->
            <div class="mt-10">

                <h2 class="text-xl font-bold text-gray-800 mb-5">
                    Recruitment Management
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                    <div class="bg-white rounded-xl shadow p-6">
                        <h3 class="font-bold text-lg text-blue-700">
                            Job Vacancies
                        </h3>
                        <p class="text-gray-500 mt-2">
                            Create and manage recruitment announcements.
                        </p>
                    </div>

                    <div class="bg-white rounded-xl shadow p-6">
                        <h3 class="font-bold text-lg text-green-700">
                            Applicants
                        </h3>
                        <p class="text-gray-500 mt-2">
                            Manage candidate information and documents.
                        </p>
                    </div>

                    <div class="bg-white rounded-xl shadow p-6">
                        <h3 class="font-bold text-lg text-purple-700">
                            Reports
                        </h3>
                        <p class="text-gray-500 mt-2">
                            Monitor recruitment progress and performance.
                        </p>
                    </div>

                </div>
            </div>
[06-12-2026 18:45] EYOB Tesfaye: <!-- Footer -->
            <div class="mt-10 text-center text-gray-500 text-sm">
                Berahle District Administration |
                Recruitment Management System
            </div>

        </div>
    </div>

</x-app-layout>