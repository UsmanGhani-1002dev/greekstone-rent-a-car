<script src="//unpkg.com/alpinejs" defer></script>

@foreach (['success' => 'green', 'error' => 'red'] as $type => $color)
@if(session('success'))
<div 
    x-data="{
        show: true,
        progress: 100,
        interval: null,
        startTimer() {
            this.interval = setInterval(() => {
                if (this.progress <= 0) {
                    clearInterval(this.interval);
                    this.show = false;
                }
                this.progress -= 1;
            }, 20);
        },
        pauseTimer() {
            clearInterval(this.interval);
        },
        resumeTimer() {
            this.startTimer();
        }
    }"
    x-init="startTimer()"
    x-show="show"
    x-transition
    @mouseenter="pauseTimer"
    @mouseleave="resumeTimer"
    class="fixed top-4 right-4 z-50 max-w-[460px] w-full rounded-lg bg-white px-5 py-[18px] shadow-lg overflow-hidden"
>
    <span class="absolute bottom-0 left-0 h-[3px] w-full bg-gray-200">
        <span class="absolute left-0 top-0 h-full bg-green-500"
              :style="'width: ' + progress + '%'"></span>
    </span>

    <div class="flex items-center">
        <span class="mr-4 flex h-[30px] w-[30px] items-center justify-center rounded-full border border-green-100 bg-green-500 ">
            <svg width="16" height="16" fill="none" viewBox="0 0 16 16" class="text-green-100">
                <path d="M15.15 3.35C14.93 3.13 14.57 3.13 14.35 3.35L5.85 11.6L1.65 7.475C1.43 7.25 1.08 7.275 0.85 7.475C0.625 7.7 0.65 8.05 0.85 8.275L5.275 12.575C5.43 12.725 5.625 12.8 5.85 12.8C6.075 12.8 6.25 12.725 6.425 12.575L15.15 4.1C15.375 3.925 15.375 3.575 15.15 3.35Z" fill="currentColor"/>
            </svg>
        </span>
        <p class="text-base font-medium text-green-600 sm:text-lg">
            {{ session('success') }}
        </p>

        <button @click="show = false" class="ml-auto text-green-500 hover:text-green-700 bg-green-100 p-2 rounded">
            <svg width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                <path
                    d="M8.8 8L14.9 1.9C15.13 1.67 15.13 1.32 14.9 1.1C14.67 0.87 14.32 0.87 14.1 1.1L8 7.2L1.9 1.1C1.67 0.87 1.32 0.87 1.1 1.1C0.87 1.32 0.87 1.67 1.1 1.9L7.2 8L1.1 14.1C0.87 14.33 0.87 14.68 1.1 14.9C1.32 15.13 1.67 15.13 1.9 14.9L8 8.8L14.1 14.9C14.33 15.13 14.68 15.13 14.9 14.9C15.13 14.68 15.13 14.33 14.9 14.1L8.8 8Z"/>
            </svg>
        </button>
    </div>
</div>
@endif
@endforeach
