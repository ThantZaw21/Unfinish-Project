<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>MovieVault — Create Account</title>

    <link rel="stylesheet" href="/Mini_Project/public/css/output.css">

    <style>
        body {
            background:
                radial-gradient(
                    circle at 15% 20%,
                    rgba(220, 38, 38, 0.12),
                    transparent 30%
                ),
                radial-gradient(
                    circle at 85% 80%,
                    rgba(127, 29, 29, 0.12),
                    transparent 30%
                ),
                #070707;
        }

        .movie-grid {
            background-image:
                linear-gradient(
                    rgba(255, 255, 255, 0.018) 1px,
                    transparent 1px
                ),
                linear-gradient(
                    90deg,
                    rgba(255, 255, 255, 0.018) 1px,
                    transparent 1px
                );

            background-size: 50px 50px;
        }

        .film-strip {
            position: absolute;
            width: 100%;
            height: 75px;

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

            height: 9px;

            background-image: repeating-linear-gradient(
                90deg,
                transparent 0,
                transparent 25px,
                rgba(255, 255, 255, 0.035) 25px,
                rgba(255, 255, 255, 0.035) 45px
            );
        }

        .film-strip::before {
            top: 8px;
        }

        .film-strip::after {
            bottom: 8px;
        }

        .glass {
            background: rgba(13, 13, 13, 0.93);

            border: 1px solid rgba(255, 255, 255, 0.08);

            box-shadow:
                0 25px 70px rgba(0, 0, 0, 0.65),
                0 0 50px rgba(127, 29, 29, 0.08);
        }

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


    <!-- Red glow -->

    <div class="fixed -left-40 -top-40
                h-[500px] w-[500px]
                rounded-full
                bg-red-700/10
                blur-[150px]
                pointer-events-none">
    </div>


    <div class="fixed -bottom-40 -right-40
                h-[500px] w-[500px]
                rounded-full
                bg-red-900/10
                blur-[150px]
                pointer-events-none">
    </div>


    <!-- Film strips -->

    <div class="film-strip fixed left-0 top-[13%]
                rotate-[-4deg]
                pointer-events-none">
    </div>

    <div class="film-strip fixed bottom-[13%] left-0
                rotate-[4deg]
                pointer-events-none">
    </div>



    <!-- =========================
         MAIN
    ========================== -->

    <main class="relative flex min-h-screen
                 items-center justify-center
                 px-5 py-5">


        <!-- =========================
             REGISTER CARD
        ========================== -->

        <div class="glass relative w-full max-w-[420px]
                    rounded-2xl
                    p-7 sm:p-8">


            <!-- Top red line -->

            <div class="absolute left-1/2 top-0
                        h-[2px] w-20
                        -translate-x-1/2
                        bg-gradient-to-r
                        from-transparent
                        via-red-600
                        to-transparent">
            </div>



            <!-- =========================
                 HEADER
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


                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                        class="h-7 w-7 text-white">

                        <path d="M4 4h16v4H4z"></path>

                        <path d="M4 8v12h16V8"></path>

                        <path d="m8 4 2 4"></path>

                        <path d="m13 4 2 4"></path>

                        <path d="m18 4 2 4"></path>

                    </svg>

                </div>


                <!-- Brand -->

                <h1 class="text-2xl font-black tracking-tight">

                    Movie<span class="text-red-600">Vault</span>

                </h1>


                <p class="mt-1.5 text-sm text-gray-500">

                    Your collection. Your stories. Your world.

                </p>

            </div>



            <!-- =========================
                 TITLE
            ========================== -->

            <div class="mb-5">

                <h2 class="text-xl font-semibold">

                    Create your account

                </h2>


                <p class="mt-1 text-sm text-gray-500">

                    Join MovieVault and start building your collection.

                </p>

            </div>



            <!-- =========================
                 FORM
            ========================== -->

            <form
                method="POST"
                action="?page=register"
                class="space-y-4">



                <!-- NAME -->
                 <?php if(isset($emailExist)): ?>
                    <div class="mb-5 rounded-lg border border-red-500/20 bg-red-500/10 px-4 py-3 text-sm text-red-400">
                        <?= htmlspecialchars($emailExist) ?>
                    </div>
                 <?php endif; ?>   
                <div>

                    <label
                        class="mb-1.5 block
                               text-sm font-medium
                               text-gray-300">

                        Full name

                    </label>


                    <input
                        type="text"
                        name="name"
                        required
                        placeholder="Thant Zaw"
                        class="input-dark w-full
                               rounded-xl
                               border border-white/10
                               px-4 py-3
                               text-sm text-white
                               outline-none
                               transition duration-300
                               placeholder:text-gray-700
                               focus:border-red-600/70
                               focus:ring-2
                               focus:ring-red-600/10">

                </div>



                <!-- EMAIL -->

                <div>

                    <label
                        class="mb-1.5 block
                               text-sm font-medium
                               text-gray-300">

                        Email address

                    </label>


                    <input
                        type="email"
                        name="email"
                        required
                        placeholder="you@example.com"
                        class="input-dark w-full
                               rounded-xl
                               border border-white/10
                               px-4 py-3
                               text-sm text-white
                               outline-none
                               transition duration-300
                               placeholder:text-gray-700
                               focus:border-red-600/70
                               focus:ring-2
                               focus:ring-red-600/10">

                </div>



                <!-- PASSWORD -->

                <div>

                    <label
                        class="mb-1.5 block
                               text-sm font-medium
                               text-gray-300">

                        Password

                    </label>


                    <input
                        type="password"
                        name="password"
                        required
                        placeholder="••••••••"
                        class="input-dark w-full
                               rounded-xl
                               border border-white/10
                               px-4 py-3
                               text-sm text-white
                               outline-none
                               transition duration-300
                               placeholder:text-gray-700
                               focus:border-red-600/70
                               focus:ring-2
                               focus:ring-red-600/10">

                </div>



                <!-- TERMS -->

                <label
                    class="flex items-start gap-3
                           text-sm leading-5
                           text-gray-500">


                    <!-- <input
                        type="checkbox"
                        required
                        class="mt-1 h-4 w-4
                               cursor-pointer
                               rounded
                               border-white/10
                               bg-white/5
                               accent-red-600"> -->


                    <!-- <span>

                        I agree to the

                        <a
                            href="#"
                            class="text-red-500
                                   transition
                                   hover:text-red-400">

                            Terms of Service

                        </a>

                        and

                        <a
                            href="#"
                            class="text-red-500
                                   transition
                                   hover:text-red-400">

                            Privacy Policy

                        </a>.

                    </span> -->

                </label>



                <!-- BUTTON -->

                <button
                    type="submit"
                    class="group relative w-full
                           overflow-hidden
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


                    <span class="relative z-10">

                        Create account

                    </span>


                    <!-- Shine effect -->

                    <div
                        class="absolute inset-0
                               -translate-x-full
                               bg-white/15
                               transition-transform
                               duration-500
                               group-hover:translate-x-full">
                    </div>

                </button>


            </form>



            <!-- =========================
                 LOGIN
            ========================== -->

            <p class="mt-5 text-center
                      text-sm text-gray-500">

                Already have an account?

                <a
                    href="?page=login"
                    class="ml-1 font-semibold
                           text-red-500
                           transition
                           hover:text-red-400">

                    Sign in

                </a>

            </p>


        </div>

    </main>

</body>

</html>