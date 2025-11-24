<!DOCTYPE html>
<html lang="cs">

<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>

    <script src="//unpkg.com/alpinejs" defer></script>
    @vite('resources/css/app.css')
</head>

<body class="bg-gray-100">

    <div x-data="dashboard()" x-init="loadFacilities()" class="min-h-screen">

        <!-- NAVBAR -->
        <nav class="flex justify-between items-center bg-sky-950 text-white px-4 py-4 fixed top-0 left-0 right-0 z-50">
            <img src="{{ asset('pics/logo_app.png') }}" alt="logo" class="h-12">

            <div class="flex items-center gap-4">
                <div class="bg-white text-black border border-black rounded-full p-1">
                    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2" />
                        <circle cx="12" cy="7" r="4" />
                    </svg>
                </div>

                <a href="{{ route('home') }}" class="bg-blue-600 px-4 py-2 rounded hover:bg-blue-700">
                    Log Out
                </a>
            </div>
        </nav>


        <!-- PAGE CONTENT -->
        <div class="flex pt-20">

            <!-- LEFT SIDEBAR (Facilities + Examinations) -->
            <aside class="w-64 bg-white border-r p-4 overflow-y-auto h-[calc(100vh-80px)]">

                <h2 class="text-xl font-bold mb-4">Zdravotnická zařízení</h2>

                <ul class="space-y-4">

                    <template x-for="facility in facilities" :key="facility.id">
                        <li>
                            <div class="font-semibold mb-1" x-text="facility.name"></div>

                            <ul class="ml-4 space-y-1 text-sm">
                                <template x-for="exam in facility.examinations" :key="exam.id">
                                    <li>
                                        <button class="w-full text-left px-2 py-1 rounded hover:bg-blue-50"
                                            @click="openExamination(exam)">
                                            <span x-text="formatDate(exam.date)"></span>
                                        </button>
                                    </li>
                                </template>
                            </ul>
                        </li>
                    </template>

                </ul>

            </aside>


            <!-- MAIN COLUMN -->
            <main class="flex-1 p-6 flex flex-col gap-4">

                <h1 class="text-3xl font-bold">Výsledky</h1>

                <!-- IMAGE SECTION -->
                <section class="bg-white flex-1 rounded shadow p-4">
                    <template x-if="centerImages.length > 0">
                        <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                            <template x-for="img in centerImages" :key="img">
                                <img :src="img" class="w-full h-48 object-contain bg-black rounded">
                            </template>
                        </div>
                    </template>

                    <template x-if="centerImages.length === 0">
                        <p class="text-gray-400">Po výběru výkonu se zde zobrazí snímky.</p>
                    </template>
                </section>

                <!-- RESULT SECTION -->
                <section class="bg-white rounded shadow p-4 h-96 overflow-auto">

                    <!-- PDF VIEWER -->
                    <template x-if="centerResult">
                        <iframe :src="centerResult" class="w-full h-full rounded border"></iframe>
                    </template>

                    <!-- Text když není PDF -->
                    <template x-if="!centerResult">
                        <p class="text-gray-400">Zde se zobrazí výsledky výkonu.</p>
                    </template>

                </section>


            </main>

        </div>


        <!-- SLIDE OVER (Procedures) -->
        <div x-show="slideOverOpen" x-transition class="fixed inset-0 flex justify-end z-50">

            <!-- BACKDROP -->
            <div class="absolute inset-0 bg-black/20" @click="slideOverOpen = false"></div>

            <!-- PANEL -->
            <div class="relative bg-white w-96 h-full shadow-xl p-6 overflow-y-auto">

                <div class="flex justify-between mb-4">
                    <h2 class="text-xl font-bold">
                        Výkony – <span x-text="examData?.date"></span>
                    </h2>

                    <button class="px-3 py-1 border rounded" @click="slideOverOpen = false">
                        Zavřít
                    </button>
                </div>

                <!-- LIST OF PROCEDURES -->
                <template x-if="!selectedProcedure">
                    <ul class="space-y-3">
                        <template x-for="proc in examData?.procedures" :key="proc.id">
                            <li>
                                <button @click="openProcedure(proc)"
                                    class="w-full text-left border px-3 py-2 rounded hover:bg-blue-50">
                                    <div class="flex justify-between">
                                        <span x-text="proc.name"></span>
                                        <span class="text-sm text-gray-600"
                                            x-text="proc.media_count + ' snímků'"></span>
                                    </div>
                                </button>
                            </li>
                        </template>
                    </ul>
                </template>


                <!-- PROCEDURE DETAIL -->
                <template x-if="selectedProcedure">
                    <div class="space-y-4">

                        <button class="text-blue-600 underline" @click="selectedProcedure = null">
                            ← Zpět
                        </button>

                        <h3 class="text-lg font-bold" x-text="selectedProcedure.name"></h3>

                        <div class="grid grid-cols-2 gap-4">
                            <template x-for="img in selectedProcedure.images" :key="img">
                                <img :src="img" class="w-full h-40 object-contain bg-black rounded">
                            </template>
                        </div>

                        <div>
                            <h4 class="font-semibold mb-1">Výsledek:</h4>
                            <p x-text="selectedProcedure.result" class="whitespace-pre-line"></p>
                        </div>

                    </div>
                </template>

            </div>

        </div>

    </div>

    <!-- ALPINE LOGIKA -->
    <script>
        function dashboard() {
            return {
                facilities: [],
                slideOverOpen: false,
                examData: null,
                selectedProcedure: null,
                centerImages: [],
                centerResult: null,

                formatDate(dateString) {
                    const d = new Date(dateString);
                    return d.toLocaleDateString("cs-CZ");
                },

                async loadFacilities() {
                    try {
                        const res = await fetch('/facilities', {
                            credentials: 'same-origin',
                            headers: {
                                'Accept': 'application/json'
                            }
                        });

                        if (!res.ok) {
                            console.error('Chyba /facilities', await res.text());
                            return;
                        }

                        this.facilities = await res.json();

                        // dotáhnout vyšetření pro každé zařízení
                        for (const f of this.facilities) {
                            const resExams = await fetch(`/facilities/${f.id}/examinations`, {
                                credentials: 'same-origin',
                                headers: {
                                    'Accept': 'application/json'
                                }
                            });

                            if (!resExams.ok) {
                                console.error('Chyba /facilities/{id}/examinations', await resExams.text());
                                continue;
                            }

                            f.examinations = await resExams.json();
                        }
                    } catch (e) {
                        console.error('JS chyba při načítání facilities', e);
                    }
                },

                async openExamination(exam) {
                    try {
                        const res = await fetch(`/examinations/${exam.id}`, {
                            credentials: 'same-origin',
                            headers: {
                                'Accept': 'application/json'
                            }
                        });

                        if (!res.ok) {
                            console.error('Chyba /examinations/{id}', await res.text());
                            return;
                        }

                        this.examData = await res.json();
                        this.selectedProcedure = null;
                        this.centerImages = [];
                        this.centerResult = null;
                        this.slideOverOpen = true;
                    } catch (e) {
                        console.error('JS chyba openExamination', e);
                    }
                },

                async openProcedure(proc) {
                    try {
                        const res = await fetch(`/procedures/${proc.id}`, {
                            credentials: 'same-origin',
                            headers: {
                                'Accept': 'application/json'
                            }
                        });

                        if (!res.ok) {
                            console.error('Chyba /procedures/{id}', await res.text());
                            return;
                        }

                        this.selectedProcedure = await res.json();
                        this.centerImages = this.selectedProcedure.images;
                        this.centerResult = this.selectedProcedure.result;
                    } catch (e) {
                        console.error('JS chyba openProcedure', e);
                    }
                }
            }
        }
    </script>

</body>

</html>
