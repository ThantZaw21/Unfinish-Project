<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>MovieVault — Login</title>

    <link rel="stylesheet" href="/Mini_Project/public/css/output.css">

    <style>
        body {
            background:
                radial-gradient(circle at 15% 20%,
                    rgba(220, 38, 38, 0.12),
                    transparent 30%),
                radial-gradient(circle at 85% 80%,
                    rgba(127, 29, 29, 0.12),
                    transparent 30%),
                #070707;
        }

        /* Subtle background grid */
        .movie-grid {
            background-image:
                linear-gradient(rgba(255, 255, 255, 0.018) 1px,
                    transparent 1px),
                linear-gradient(90deg,
                    rgba(255, 255, 255, 0.018) 1px,
                    transparent 1px);

            background-size: 50px 50px;
        }

        /* Film strip */
        .film-strip {
            position: absolute;
            width: 100%;
            height: 80px;

            background: rgba(255, 255, 255, 0.012);

            border-top: 1px solid rgba(255, 255, 255, 0.035);
            border-bottom: 1px solid rgba(255, 255, 255, 0.035);
        }

        .film-strip::before,
        .film-strip::after {
            content: "";

            position: absolute;
            left: 0;
            right: 0;

            height: 10px;

            background-image: repeating-linear-gradient(90deg,
                    transparent 0,
                    transparent 25px,
                    rgba(255, 255, 255, 0.035) 25px,
                    rgba(255, 255, 255, 0.035) 45px);
        }

        .film-strip::before {
            top: 9px;
        }

        .film-strip::after {
            bottom: 9px;
        }

        /* Login card */
        .glass {
            background: rgba(13, 13, 13, 0.92);

            border: 1px solid rgba(255, 255, 255, 0.08);

            box-shadow:
                0 25px 70px rgba(0, 0, 0, 0.65),
                0 0 50px rgba(127, 29, 29, 0.08);
        }

        /* Inputs */
        .input-dark {
            background: rgba(255, 255, 255, 0.035);
        }

        .input-dark:focus {
            background: rgba(255, 255, 255, 0.055);
        }
    </style>

</head>


<body class="min-h-screen overflow-hidden text-white">


    <!-- =========================
         BACKGROUND
    ========================== -->

    <div class="movie-grid fixed inset-0 pointer-events-none"></div>


    <!-- Red glow - top left -->
    <div class="fixed -left-40 -top-40
                h-[500px] w-[500px]
                rounded-full
                bg-red-700/10
                blur-[150px]
                pointer-events-none">
    </div>


    <!-- Red glow - bottom right -->
    <div class="fixed -bottom-40 -right-40
                h-[500px] w-[500px]
                rounded-full
                bg-red-900/10
                blur-[150px]
                pointer-events-none">
    </div>


    <!-- Film strips -->
    <div class="film-strip fixed left-0 top-[12%]
                rotate-[-4deg]
                pointer-events-none">
    </div>

    <div class="film-strip fixed bottom-[12%] left-0
                rotate-[4deg]
                pointer-events-none">
    </div>



    <!-- =========================
         MAIN
    ========================== -->

    <main class="relative flex min-h-screen
                 items-center justify-center
                 px-5 py-8">


        <!-- =========================
             LOGIN CARD
        ========================== -->

        <div class="glass relative w-full max-w-[420px]
                    rounded-2xl
                    p-7 sm:p-8">


            <!-- Small red line -->
            <div class="absolute left-1/2 top-0
                        h-[2px] w-20
                        -translate-x-1/2
                        bg-gradient-to-r
                        from-transparent
                        via-red-600
                        to-transparent">
            </div>



            <!-- =========================
                 LOGO
            ========================== -->

            <div class="mb-6 text-center">


                <!-- Logo -->
                <div class="mx-auto mb-4
                            flex h-14 w-14
                            items-center justify-center
                            rounded-xl
                            bg-gradient-to-br
                            from-red-600
                            to-red-800
                            shadow-lg
                            shadow-red-900/30">


                    <!-- Clapperboard icon -->
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.8" class="h-7 w-7 text-white">

                        <path d="M4 4h16v4H4z"></path>

                        <path d="M4 8v12h16V8"></path>

                        <path d="m8 4 2 4"></path>

                        <path d="m13 4 2 4"></path>

                        <path d="m18 4 2 4"></path>

                    </svg>

                </div>


                <!-- MovieVault -->
                <h1 class="text-2xl font-black tracking-tight">

                    Movie<span class="text-red-600">Vault</span>

                </h1>


                <p class="mt-1.5 text-sm text-gray-500">

                    Your collection. Your stories. Your world.

                </p>

            </div>



            <!-- =========================
                 WELCOME
            ========================== -->

            <div class="mb-5">

                <h2 class="text-xl font-semibold">

                    Welcome back

                </h2>


                <p class="mt-1 text-sm text-gray-500">

                    Sign in to continue watching.

                </p>

            </div>



            <!-- =========================
                 FORM
            ========================== -->

            <form method="POST" action="?page=login" class="space-y-4">



                <!-- =========================
                     EMAIL
                ========================== -->

                <div>
                    <?php if (isset($error)): ?>
                    <div class="mb-5 rounded-lg border border-red-500/20 bg-red-500/10 px-4 py-3 text-sm text-red-400">
                    <?= htmlspecialchars($error) ?>
                </div>
                <?php endif; ?>

                    <label class="mb-2 block
                               text-sm font-medium
                               text-gray-300">

                        Email address

                    </label>


                    <div class="relative">


                        <!-- Email icon -->
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" class="absolute left-4 top-1/2
                                   h-5 w-5
                                   -translate-y-1/2
                                   text-gray-600">

                            <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5
                                   a2.25 2.25 0 0 1-2.25 2.25h-15
                                   a2.25 2.25 0 0 1-2.25-2.25V6.75
                                   m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15
                                   a2.25 2.25 0 0 0-2.25 2.25
                                   m19.5 0v.243
                                   a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615
                                   a2.25 2.25 0 0 1-2.36 0l-7.5-4.615
                                   A2.25 2.25 0 0 1 2.25 6.993V6.75">
                            </path>

                        </svg>


                        <input type="email" name="email" required placeholder="you@example.com" class="input-dark w-full
                                   rounded-xl
                                   border border-white/10
                                   py-3 pl-12 pr-4
                                   text-sm text-white
                                   outline-none
                                   transition duration-300
                                   placeholder:text-gray-700
                                   focus:border-red-600/70
                                   focus:ring-2
                                   focus:ring-red-600/10">

                    </div>

                </div>



                <!-- =========================
                     PASSWORD
                ========================== -->

                <div>


                    <div class="mb-2 flex
                                items-center
                                justify-between">


                        <label class="text-sm font-medium
                                   text-gray-300">

                            Password

                        </label>


                        <a href="#" class="text-xs font-medium
                                   text-red-500
                                   transition
                                   hover:text-red-400">

                            Forgot password?

                        </a>

                    </div>



                    <div class="relative">


                        <!-- Lock icon -->
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" class="absolute left-4 top-1/2
                                   h-5 w-5
                                   -translate-y-1/2
                                   text-gray-600">

                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75
                                   a4.5 4.5 0 0 0-9 0v3.75
                                   m-.75 0h10.5
                                   a2.25 2.25 0 0 1 2.25 2.25v6
                                   a2.25 2.25 0 0 1-2.25 2.25H6.75
                                   a2.25 2.25 0 0 1-2.25-2.25v-6
                                   a2.25 2.25 0 0 1 2.25-2.25Z">
                            </path>

                        </svg>


                        <input type="password" name="password" required placeholder="••••••••" class="input-dark w-full
                                   rounded-xl
                                   border border-white/10
                                   py-3 pl-12 pr-4
                                   text-sm text-white
                                   outline-none
                                   transition duration-300
                                   placeholder:text-gray-700
                                   focus:border-red-600/70
                                   focus:ring-2
                                   focus:ring-red-600/10">

                    </div>

                </div>



                <!-- =========================
                     REMEMBER ME
                ========================== -->

                <div class="flex items-center gap-3">


                    <input type="checkbox" class="h-4 w-4
                               cursor-pointer
                               rounded
                               border-white/10
                               bg-white/5
                               accent-red-600">


                    <span class="text-sm text-gray-500">

                        Remember me

                    </span>

                </div>



                <!-- =========================
                     SIGN IN BUTTON
                ========================== -->

                <button type="submit" class="w-full
                           rounded-xl
                           bg-red-600
                           py-3.5
                           text-sm font-semibold
                           text-white
                           shadow-lg
                           shadow-red-900/20
                           transition duration-300
                           hover:bg-red-500
                           hover:shadow-red-900/40">

                    Sign in to MovieVault

                </button>


            </form>



            <!-- =========================
                 REGISTER
            ========================== -->

            <p class="mt-5 text-center text-sm text-gray-500">

                New to MovieVault?

                <a href="?page=register" class="ml-1 font-semibold
                           text-red-500
                           transition
                           hover:text-red-400">

                    Create your account

                </a>

            </p>



            <!-- =========================
                 FOOTER
            ========================== -->

            <p class="mt-5 text-center text-[11px] text-gray-700">

                © 2026 MovieVault · Your personal movie library

            </p>


        </div>

    </main>

</body>

</html>