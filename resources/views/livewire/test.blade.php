<div>
    <div>
        <label for="region" class="block text-sm font-medium text-gray-700">Select Region</label>
        <select id="region" wire:model.live="current_address_region_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
            <option value="">Select a region</option>
            @foreach($regions as $region)
                <option value="{{ $region->id }}">{{ $region->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="mt-4">
        <label for="township" class="block text-sm font-medium text-gray-700">Select Township</label>
        <select id="township" wire:model="current_address_township_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
            <option value="">Select a township</option>
            @if(!empty($townships))
                @foreach($townships as $township)
                    <option value="{{ $township['id'] }}">{{ $township['name'] }}</option>
                @endforeach
            @else
                <option value="">No townships available</option>
            @endif
        </select>
    </div>

    <div wire:loading class="mt-2 text-gray-500">Loading townships...</div>


        <script>
            document.addEventListener('livewire:init', () => {

                let dbRequest = indexedDB.open('TownshipsDB', 1);

                dbRequest.onupgradeneeded = (event) => {
                    let db = event.target.result;
                    if (!db.objectStoreNames.contains('townships')) {
                        db.createObjectStore('townships', { keyPath: 'region_id' });
                    }
                };

                dbRequest.onerror = (event) => {
                    console.error('IndexedDB error:', event.target.errorCode);
                };

                // Handle region change
                Livewire.on('region-changed', ({ regionId }) => {

                    console.log('Region changed to:', regionId);
                    if (!regionId) {
                        Livewire.dispatch('set-townships', { townships: [] });
                        return;
                    }

                    dbRequest = indexedDB.open('TownshipsDB', 1);

                    dbRequest.onsuccess = (event) => {
                        let db = event.target.result;
                        let transaction = db.transaction(['townships'], 'readonly');
                        let store = transaction.objectStore('townships');
                        let request = store.get(parseInt(regionId));

                        request.onsuccess = () => {
                            console.log('Retrieved from IndexedDB:', request.result);
                            if (request.result && Array.isArray(request.result.townships)) {
                                // Filter townships by region_id
                                let townships = request.result.townships.filter(t => t.region_id === parseInt(regionId));
                                console.log('Filtered townships:', townships);
                                Livewire.dispatch('set-townships', { townships });
                            } else {
                                console.log('No townships in IndexedDB, fetching from server');
                                Livewire.dispatch('fetch-townships', { regionId });
                            }
                        };

                        request.onerror = () => {
                            console.error('Error retrieving from IndexedDB:', request.error);
                            Livewire.dispatch('fetch-townships', { regionId });
                        };
                    };
                });

                // Store townships in IndexedDB
                Livewire.on('store-townships', ({ regionId, townships }) => {
                    dbRequest = indexedDB.open('TownshipsDB', 1);

                    dbRequest.onsuccess = (event) => {
                        let db = event.target.result;
                        let transaction = db.transaction(['townships'], 'readwrite');
                        let store = transaction.objectStore('townships');
                        let data = { region_id: parseInt(regionId), townships };

                        let request = store.put(data);

                        request.onsuccess = () => {
                            console.log(`Townships for region ${regionId} stored in IndexedDB`);

                            Livewire.dispatch('set-townships', { townships });
                        };

                        request.onerror = () => {
                            console.error('Error storing in IndexedDB:', request.error);
                        };
                    };
                });
            });
        </script>

</div>
