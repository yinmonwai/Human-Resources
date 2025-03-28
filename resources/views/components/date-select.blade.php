<div
    x-data="{
        value: @entangle($attributes->wire('model')),
        day: '',
        month: '',
        year: '',

        updateFormattedValue() {
            if (this.day && this.month && this.year.length === 4) {
                const day = parseInt(this.day, 10);
                const month = parseInt(this.month, 10);
                const year = parseInt(this.year, 10);
                const date = new Date(year, month - 1, day);

                if (!isNaN(date.getTime()) && date.getDate() === day && date.getMonth() + 1 === month) {
                    this.value = `${year}-${('0' + month).slice(-2)}-${('0' + day).slice(-2)}`;
                } else {
                    this.value = null;
                }
            } else {
                this.value = null;
            }
        },

        moveToNext($event, nextRef) {
            if ($event.target.value.length === $event.target.maxLength || $event.key === 'ArrowRight') {
                $refs[nextRef].focus();
            }
        },

        moveToPrev($event, prevRef) {
            if ($event.key === 'ArrowLeft' && !$event.target.value) {
                $refs[prevRef].focus();
            }
        },

        clearInput() {
            this.day = '';
            this.month = '';
            this.year = '';
            this.value = null;
        }
    }"
    x-effect="if (value) { 
        let parts = value.split('-');
        if (parts.length === 3) {
            year = parts[0];
            month = parts[1].replace(/^0/, ''); 
            day = parts[2].replace(/^0/, ''); 
        }
    }"
>
    <div class="flex items-center space-x-2  bg-gray-50 border rounded-md p-1">
        <input
            x-model="day"
            x-ref="dayInput"
            type="text"
            maxlength="2"
            class="w-9 text-center bg-gray-50 text-gray-900 text-sm rounded-lg border-none focus:ring-green-500 focus:border-green-500  p-2"
            placeholder="DD"
            @input="moveToNext($event, 'monthInput')"
            @keydown.right="moveToNext($event, 'monthInput')"
            @keydown.left="moveToPrev($event, 'dayInput')"
            @change="updateFormattedValue()"
        />
        <span>/</span>
        <input
            x-model="month"
            x-ref="monthInput"
            type="text"
            maxlength="2"
            class="w-9 text-center bg-gray-50 text-gray-900 text-sm rounded-lg border-none focus:ring-green-500 focus:border-green-500  p-2"
            placeholder="MM"
            @input="moveToNext($event, 'yearInput')"
            @keydown.right="moveToNext($event, 'yearInput')"
            @keydown.left="moveToPrev($event, 'dayInput')"
            @change="updateFormattedValue()"
        />
        <span>/</span>
        <input
            x-model="year"
            x-ref="yearInput"
            type="text"
            maxlength="4"
            class="w-12 text-center bg-gray-50 text-gray-900 text-sm rounded-lg border-none focus:ring-green-500 focus:border-green-500  p-2"
            placeholder="YYYY"
            @keydown.left="moveToPrev($event, 'monthInput')"
            @change="updateFormattedValue()"
        />
    </div>
    
    <input type="hidden" x-model="value">
</div>
