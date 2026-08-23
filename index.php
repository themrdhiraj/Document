<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>DocVault - Mobile Document Manager</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-slate-100 text-slate-900 font-sans antialiased min-h-screen pb-24 selection:bg-indigo-500 selection:text-white">

    <!-- Mobile Top Header Bar -->
    <header class="sticky top-0 z-30 bg-white/80 backdrop-blur-md border-b border-slate-200 px-4 py-3">
        <div class="max-w-md mx-auto flex justify-between items-center">
            <div class="flex items-center space-x-2">
                <div class="w-8 h-8 rounded-lg bg-indigo-600 text-white flex items-center justify-center font-bold shadow-sm shadow-indigo-200">
                    <i class="fa-solid fa-vault text-sm"></i>
                </div>
                <h1 class="font-bold text-base tracking-tight text-slate-800">DocVault</h1>
            </div>
            <div class="flex items-center space-x-2">
                <span class="text-xs font-medium bg-indigo-50 text-indigo-600 px-2.5 py-1 rounded-full">UI Design</span>
            </div>
        </div>
    </header>

    <!-- Main Mobile Content Area -->
    <main class="max-w-md mx-auto px-4 pt-4">

        <!-- Search Bar -->
        <div class="relative mb-3">
            <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                <i class="fa-solid fa-search text-xs"></i>
            </span>
            <input type="text" id="searchInput" placeholder="Search license, bill book, policy..." class="w-full pl-10 pr-4 py-3 bg-white border border-slate-200 rounded-2xl text-xs focus:outline-none focus:ring-2 focus:ring-indigo-500 shadow-xs">
        </div>

        <!-- Category Horizontal Pills -->
        <div class="flex gap-2 overflow-x-auto pb-3 mb-2 no-scrollbar">
            <button onclick="filterCategory('All')" class="category-btn px-4 py-2 text-xs rounded-xl font-medium whitespace-nowrap shadow-xs transition shrink-0 bg-indigo-600 text-white shadow-indigo-200">All</button>
            <button onclick="filterCategory('Vehicle')" class="category-btn px-4 py-2 text-xs rounded-xl font-medium whitespace-nowrap shadow-xs transition shrink-0 bg-white border border-slate-200 text-slate-600 hover:bg-slate-50">Vehicle</button>
            <button onclick="filterCategory('Personal')" class="category-btn px-4 py-2 text-xs rounded-xl font-medium whitespace-nowrap shadow-xs transition shrink-0 bg-white border border-slate-200 text-slate-600 hover:bg-slate-50">Personal</button>
            <button onclick="filterCategory('Insurance')" class="category-btn px-4 py-2 text-xs rounded-xl font-medium whitespace-nowrap shadow-xs transition shrink-0 bg-white border border-slate-200 text-slate-600 hover:bg-slate-50">Insurance</button>
            <button onclick="filterCategory('Bills')" class="category-btn px-4 py-2 text-xs rounded-xl font-medium whitespace-nowrap shadow-xs transition shrink-0 bg-white border border-slate-200 text-slate-600 hover:bg-slate-50">Bills</button>
        </div>

        <!-- Document List Feed (Mobile Optimized Cards) -->
        <div id="documentList" class="space-y-3">
            <!-- Injected via JavaScript for preview -->
        </div>
    </main>

    <!-- Sticky Bottom Navigation Bar -->
    <nav class="fixed bottom-0 left-0 right-0 bg-white/90 backdrop-blur-lg border-t border-slate-200 py-2.5 px-6 z-30">
        <div class="max-w-md mx-auto flex justify-around items-center">
            <a href="#" class="flex flex-col items-center text-indigo-600 space-y-0.5">
                <i class="fa-solid fa-house text-base"></i>
                <span class="text-[10px] font-medium">Home</span>
            </a>
            <button onclick="toggleModal()" class="w-12 h-12 bg-indigo-600 hover:bg-indigo-700 active:scale-95 text-white rounded-full flex items-center justify-center shadow-md shadow-indigo-300 transition -mt-5 border-4 border-slate-100 cursor-pointer">
                <i class="fa-solid fa-plus text-sm"></i>
            </button>
            <a href="#" onclick="alert('Offline mode design preview.'); return false;" class="flex flex-col items-center text-slate-400 hover:text-slate-600 space-y-0.5">
                <i class="fa-solid fa-shield-halved text-base"></i>
                <span class="text-[10px] font-medium">Offline</span>
            </a>
        </div>
    </nav>

    <!-- Upload Modal (Mobile Bottom-Sheet Style) -->
    <div id="uploadModal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs hidden items-end sm:items-center justify-center sm:px-4 z-50 transition-opacity">
        <div class="bg-white rounded-t-3xl sm:rounded-3xl max-w-md w-full p-6 shadow-2xl max-h-[90vh] overflow-y-auto">
            <div class="flex justify-between items-center mb-4 pb-2 border-b border-slate-100">
                <h3 class="font-bold text-base text-slate-900">Add New Document</h3>
                <button onclick="toggleModal()" class="w-8 h-8 rounded-full bg-slate-100 text-slate-500 flex items-center justify-center text-sm cursor-pointer"><i class="fa-solid fa-xmark"></i></button>
            </div>
            <form onsubmit="event.preventDefault(); toggleModal(); alert('Document prototype saved!');" class="space-y-3.5">
                <div>
                    <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1">Document Title *</label>
                    <input type="text" required placeholder="e.g., Scarlett Queen Bill Book" class="w-full px-3.5 py-2.5 border border-slate-200 rounded-xl text-xs bg-slate-50/50 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1">Category *</label>
                        <select class="w-full px-3.5 py-2.5 border border-slate-200 rounded-xl text-xs bg-slate-50/50 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            <option value="Vehicle">Vehicle</option>
                            <option value="Personal">Personal</option>
                            <option value="Insurance">Insurance</option>
                            <option value="Bills">Bills</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1">Expiry Date</label>
                        <input type="date" class="w-full px-3.5 py-2.5 border border-slate-200 rounded-xl text-xs bg-slate-50/50 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1">Identifier / No.</label>
                        <input type="text" placeholder="Policy or Card No" class="w-full px-3.5 py-2.5 border border-slate-200 rounded-xl text-xs bg-slate-50/50 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1">Issuer / Office</label>
                        <input type="text" placeholder="e.g., DoTM Nepal" class="w-full px-3.5 py-2.5 border border-slate-200 rounded-xl text-xs bg-slate-50/50 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1">Document Scan / Photo *</label>
                    <input type="file" required accept=".jpg,.jpeg,.png,.pdf" class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-600 hover:file:bg-indigo-100">
                </div>
                <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 active:scale-98 text-white font-medium py-3 rounded-xl text-xs transition shadow-sm shadow-indigo-200 mt-2 cursor-pointer">Save to Vault</button>
            </form>
        </div>
    </div>

    <!-- Frontend Prototype Script -->
    <script>
        const mockDocuments = [
            { title: "Vehicle Bill Book", category: "Vehicle", identifier: "SC-9821", issuer: "Transport Office", expiry: "2084-01-15", status: "Active" },
            { title: "Driving License", category: "Personal", identifier: "01-02-889921", issuer: "DoTM Nepal", expiry: "2031-08-12", status: "Active" },
            { title: "Third-Party Insurance", category: "Insurance", identifier: "POL-99281", issuer: "General Insurance", expiry: "2083-06-15", status: "Due Soon" },
            { title: "Electricity Bill", category: "Bills", identifier: "SCN-4491", issuer: "NEA Portal", expiry: "2083-04-30", status: "Active" }
        ];

        let currentFilter = 'All';

        function renderDocuments(filter = 'All', search = '') {
            const container = document.getElementById('documentList');
            container.innerHTML = '';

            const filtered = mockDocuments.filter(doc => {
                const matchesCat = filter === 'All' || doc.category === filter;
                const matchesSearch = doc.title.toLowerCase().includes(search.toLowerCase()) || 
                                      doc.identifier.toLowerCase().includes(search.toLowerCase()) || 
                                      doc.issuer.toLowerCase().includes(search.toLowerCase());
                return matchesCat && matchesSearch;
            });

            if (filtered.length === 0) {
                container.innerHTML = `
                    <div class="text-center py-16 bg-white rounded-3xl border border-slate-200 px-6">
                        <div class="w-14 h-14 bg-slate-50 text-slate-300 rounded-2xl flex items-center justify-center mx-auto mb-3 text-xl">
                            <i class="fa-solid fa-folder-open"></i>
                        </div>
                        <p class="text-slate-700 font-medium text-sm">No documents found</p>
                        <p class="text-slate-400 text-xs mt-1">Try adjusting your filter or search terms.</p>
                    </div>`;
                return;
            }

            filtered.forEach(doc => {
                let icon = 'fa-file-shield';
                let iconBg = 'bg-indigo-50 text-indigo-600';
                let badgeClass = 'bg-emerald-50 text-emerald-600 border-emerald-100';

                if (doc.category === 'Vehicle') { icon = 'fa-motorcycle'; iconBg = 'bg-blue-50 text-blue-600'; }
                else if (doc.category === 'Personal') { icon = 'fa-id-card'; iconBg = 'bg-purple-50 text-purple-600'; }
                else if (doc.category === 'Insurance') { icon = 'fa-shield-halved'; iconBg = 'bg-amber-50 text-amber-600'; }
                else if (doc.category === 'Bills') { icon = 'fa-file-invoice-dollar'; iconBg = 'bg-emerald-50 text-emerald-600'; }

                if (doc.status === 'Due Soon') {
                    badgeClass = 'bg-amber-50 text-amber-600 border-amber-100';
                }

                container.innerHTML += `
                    <div class="bg-white p-4 rounded-2xl border border-slate-200/85 shadow-xs flex flex-col justify-between active:scale-[0.99] transition transform">
                        <div class="flex justify-between items-start mb-2.5">
                            <div class="flex items-center space-x-3">
                                <div class="w-11 h-11 rounded-xl ${iconBg} flex items-center justify-center text-sm font-bold shrink-0">
                                    <i class="fa-solid ${icon}"></i>
                                </div>
                                <div>
                                    <h3 class="font-semibold text-slate-900 text-sm leading-tight">${doc.title}</h3>
                                    <p class="text-[11px] text-slate-400 mt-0.5">${doc.issuer}</p>
                                </div>
                            </div>
                            <span class="px-2.5 py-0.5 text-[10px] font-bold rounded-full border ${badgeClass}">${doc.status}</span>
                        </div>
                        <div class="text-xs text-slate-600 space-y-1 mb-3.5 bg-slate-50/80 p-2.5 rounded-xl">
                            <div class="flex justify-between items-center">
                                <span class="text-slate-400 text-[11px]">Number:</span> 
                                <span class="font-semibold text-slate-700 font-mono text-[11px]">${doc.identifier}</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-slate-400 text-[11px]">Valid Till:</span> 
                                <span class="font-semibold text-slate-700 text-[11px]">${doc.expiry}</span>
                            </div>
                        </div>
                        <div class="flex space-x-2">
                            <button onclick="alert('Opening scan viewer for ${doc.title}')" class="flex-1 text-center bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs py-2 rounded-xl font-medium transition flex items-center justify-center space-x-1.5 cursor-pointer">
                                <i class="fa-solid fa-eye text-[10px] text-slate-400"></i>
                                <span>View Scan</span>
                            </button>
                        </div>
                    </div>`;
            });
        }

        function filterCategory(category) {
            currentFilter = category;
            document.querySelectorAll('.category-btn').forEach(btn => {
                if (btn.textContent.trim() === category) {
                    btn.className = "category-btn px-4 py-2 text-xs rounded-xl font-medium whitespace-nowrap shadow-xs transition shrink-0 bg-indigo-600 text-white shadow-indigo-200";
                } else {
                    btn.className = "category-btn px-4 py-2 text-xs rounded-xl font-medium whitespace-nowrap shadow-xs transition shrink-0 bg-white border border-slate-200 text-slate-600 hover:bg-slate-50";
                }
            });
            const searchVal = document.getElementById('searchInput').value;
            renderDocuments(currentFilter, searchVal);
        }

        document.getElementById('searchInput').addEventListener('input', (e) => {
            renderDocuments(currentFilter, e.target.value);
        });

        function toggleModal() {
            const modal = document.getElementById('uploadModal');
            modal.classList.toggle('hidden');
            modal.classList.toggle('flex');
        }

        // Initial load
        renderDocuments();
    </script>
</body>
</html>
