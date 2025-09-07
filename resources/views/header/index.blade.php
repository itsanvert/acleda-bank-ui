<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ACLEDA Bank</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <nav class="bg-blue-950">
        <div class="flex justify-between items-center text-sm text-white py-4 px-5 font-bold rounded">
            <!-- Logo -->
            <div class="flex-shrink-0">
                <img src="/logo.png" alt="logo" class="w-32 h-auto sm:w-40 md:w-48 lg:w-52">
            </div>

            <!-- Desktop Menu -->
            <div class="hidden lg:flex gap-4 items-center">
                <a href="#" class="px-3 py-2 text-white hover:bg-blue-900 rounded transition duration-300 ease-in-out whitespace-nowrap">SPECIAL OFFERS</a>
                <a href="#" class="px-3 py-2 text-white hover:bg-blue-900 rounded transition duration-300 ease-in-out whitespace-nowrap">ABOUT ACLEDA</a>
                <a href="#" class="px-3 py-2 text-white hover:bg-blue-900 rounded transition duration-300 ease-in-out whitespace-nowrap">SEARCH</a>
                <a href="#" class="px-3 py-2 text-yellow-500 hover:bg-blue-900 rounded transition duration-300 ease-in-out whitespace-nowrap">INTERNET BANKING</a>
                
            </div>
            <!-- Mobile Menu Button -->
            <button id="mobile-menu-button" class="lg:hidden flex flex-col justify-center items-center w-8 h-8 space-y-1">
                <span class="block w-6 h-0.5 bg-white transition-all duration-300"></span>
                <span class="block w-6 h-0.5 bg-white transition-all duration-300"></span>
                <span class="block w-6 h-0.5 bg-white transition-all duration-300"></span>
            </button>
        </div>

        <!-- Mobile Menu -->
        <div id="mobile-menu" class="lg:hidden hidden bg-blue-900">
            <div class="px-5 py-2 space-y-1">
                <a href="#" class="block px-3 py-2 text-white hover:bg-blue-800 rounded transition duration-300 ease-in-out">SPECIAL OFFERS</a>
                <a href="#" class="block px-3 py-2 text-white hover:bg-blue-800 rounded transition duration-300 ease-in-out">ABOUT ACLEDA</a>
                <a href="#" class="block px-3 py-2 text-white hover:bg-blue-800 rounded transition duration-300 ease-in-out">SEARCH</a>
                <select class="block px-3 py-2 text-white hover:bg-blue-800 rounded transition duration-300 ease-in-out">
                    <option value="1">Option 1</option>
                    <option value="2">Option 2</option>
                    <option value="3">Option 3</option>
                </select>
            </div>
        </div>
    </nav>



    <script>
        const mobileMenuButton = document.getElementById('mobile-menu-button');
        const mobileMenu = document.getElementById('mobile-menu');
        const menuBars = mobileMenuButton.querySelectorAll('span');

        mobileMenuButton.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');

            // Animate hamburger to X
            if (mobileMenu.classList.contains('hidden')) {
                // Reset to hamburger
                menuBars[0].style.transform = 'rotate(0deg) translateY(0)';
                menuBars[1].style.opacity = '1';
                menuBars[2].style.transform = 'rotate(0deg) translateY(0)';
            } else {
                // Transform to X
                menuBars[0].style.transform = 'rotate(45deg) translateY(6px)';
                menuBars[1].style.opacity = '0';
                menuBars[2].style.transform = 'rotate(-45deg) translateY(-6px)';
            }
        });
    </script>



    <!-- Quick Actions -->

    <!-- Mobile menu script (existing code) -->
    <script>
        const mobileMenuButton = document.getElementById('mobile-menu-button');
        const mobileMenu = document.getElementById('mobile-menu');
        const menuBars = mobileMenuButton.querySelectorAll('span');

        mobileMenuButton.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');

            // Animate hamburger to X
            if (mobileMenu.classList.contains('hidden')) {
                // Reset to hamburger
                menuBars[0].style.transform = 'rotate(0deg) translateY(0)';
                menuBars[1].style.opacity = '1';
                menuBars[2].style.transform = 'rotate(0deg) translateY(0)';
            } else {
                // Transform to X
                menuBars[0].style.transform = 'rotate(45deg) translateY(6px)';
                menuBars[1].style.opacity = '0';
                menuBars[2].style.transform = 'rotate(-45deg) translateY(-6px)';
            }
        });
    </script>
</body>
</html>
