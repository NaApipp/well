w
<?php
session_start();
if (isset($_SESSION['role'])) {
    header("Location: " . $_SESSION['role'] . ".php");
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Sistem Restoran</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

</head>

<body>
    <div class="flex justify-center items-center h-screen bg-gray-50">
        <!-- Login Page -->
        <section>
            <div class="flex bg-white items-center justify-center px-4 py-10 sm:px-6 sm:py-16 lg:px-8 lg:py-8">
                <div class="xl:mx-auto xl:w-full shadow-md p-6 xl:max-w-sm 2xl:max-w-md rounded-xl">
                    <div class="mb-2 flex justify-center"></div>
                    <h2 class="text-center text-2xl font-bold leading-tight text-black">
                        Masuk ke akun Anda
                    </h2>
                    <form class="mt-8" method="POST" action="function/login.php">
                        <div class="space-y-5">
                            <div>
                                <label class="text-base font-medium text-gray-900">
                                    Username
                                </label>
                                <div class="mt-2">
                                    <input placeholder="Username" type="text" name="username" required
                                        class="flex h-10 w-full rounded-md border border-gray-300 bg-transparent px-3 py-2 text-sm placeholder:text-gray-400 focus:outline-none focus:ring-1 focus:ring-gray-400 focus:ring-offset-1 disabled:cursor-not-allowed disabled:opacity-50" />
                                </div>
                            </div>
                            <div>
                                <div class="flex items-center justify-between">
                                    <label class="text-base font-medium text-gray-900">
                                        Kata Sandi
                                    </label>
                                </div>
                                <div class="mt-2">
                                    <input placeholder="Kata Sandi" type="password" name="password" required
                                        class="flex h-10 w-full rounded-md border border-gray-300 bg-transparent px-3 py-2 text-sm placeholder:text-gray-400 focus:outline-none focus:ring-1 focus:ring-gray-400 focus:ring-offset-1 disabled:cursor-not-allowed disabled:opacity-50" />
                                </div>
                            </div>
                            <div>
                                <button
                                    class="inline-flex w-full items-center justify-center rounded-md bg-black px-3.5 py-2.5 font-semibold leading-7 text-white hover:bg-black/80 transition-all"
                                    type="submit" name="login">
                                    Masuk Sekarang
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </section>
    </div>
</body>

</html>