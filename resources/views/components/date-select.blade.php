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
                
                // Validate day and month ranges
                if (month < 1 || month > 12 || day < 1 || day > 31) {
                    this.value = null;
                    return;
                }
                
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
            const value = $event.target.value;
            const max = $event.target.getAttribute('data-max');
            
            // Validate against max value before moving
            if (max && parseInt(value) > parseInt(max)) {
                $event.target.value = max;
                this[$event.target.name] = max;
            }
            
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
        },
        
        validateInput($event) {

            $event.target.value = $event.target.value.replace(/[^0-9]/g, '');
            this[$event.target.name] = $event.target.value;

            const value = $event.target.value;
            const max = $event.target.getAttribute('data-max');
            
            if (value && max && parseInt(value) > parseInt(max)) {
                $event.target.value = max;
                this[$event.target.name] = max;
            }
            
            this.updateFormattedValue();
        },
         handleKeydown($event) {
            // Prevent non-numeric keys except navigation and control keys
            if (!/^[0-9]$/.test($event.key) && 
                !['ArrowLeft', 'ArrowRight', 'ArrowUp', 'ArrowDown', 'Backspace', 'Delete', 'Tab'].includes($event.key)) {
                $event.preventDefault();
            }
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

    <div class="flex items-center space-x-2 bg-gray-50 border rounded-md p-1">
        <input
            x-model="day"
            x-ref="dayInput"
            name="day"
            type="text"
            maxlength="2"
            data-max="31"
            class="w-9 text-center bg-gray-50 text-gray-900 text-sm rounded-lg border-none focus:ring-green-500 focus:border-green-500 p-2"
            placeholder="DD"
            @input="moveToNext($event, 'monthInput')"
            @keydown.right="moveToNext($event, 'monthInput')"
            @keydown.left="moveToPrev($event, 'dayInput')"
            @change="validateInput($event)"
            @keydown="handleKeydown($event)"
        />
        <span>/</span>
        <input
            x-model="month"
            x-ref="monthInput"
            name="month"
            type="text"
            maxlength="2"
            data-max="12"
            class="w-9 text-center bg-gray-50 text-gray-900 text-sm rounded-lg border-none focus:ring-green-500 focus:border-green-500 p-2"
            placeholder="MM"
            @input="moveToNext($event, 'yearInput')"
            @keydown.right="moveToNext($event, 'yearInput')"
            @keydown.left="moveToPrev($event, 'dayInput')"
            @change="validateInput($event)"
            @keydown="handleKeydown($event)"
        />
        <span>/</span>
        <input
            x-model="year"
            x-ref="yearInput"
            type="text"
            maxlength="4"
            class="w-12 text-center bg-gray-50 text-gray-900 text-sm rounded-lg border-none focus:ring-green-500 focus:border-green-500 p-2"
            placeholder="YYYY"
            @keydown.left="moveToPrev($event, 'monthInput')"
            @change="updateFormattedValue()"
            @keydown="handleKeydown($event)"
        />
    </div>
    
    <input type="hidden" x-model="value">
</div>