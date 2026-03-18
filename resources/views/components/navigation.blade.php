<div class="bg-gray-800 px-4 py-4 flex items-center justify-between">
    <div class="flex items-center space-x-3">
        <a href="{{ $backLink }}">
        <button class="bg-gray-100 hover:bg-gray-300 text-white px-3 py-1 rounded flex items-center">
            <img src="{{ asset($titleimage) }}" alt="Back" class="h-5 w-5" />
        </button>
        </a>
        <span class="text-white text-2xl">{{ $title }}</span>
    </div>

    <div class="flex items-center space-x-3">
        @if (!empty($button1Action))
            <form action="{{ $button1Action }}" method="POST">
                @csrf
                <button type="submit" class="px-3 py-2 rounded flex items-center justify-center" style="background: -webkit-linear-gradient(top, #ededed 0%, #c4c4c4 100%);">
                    <img src="{{ asset($button1Image) }}" alt="Button 1" class="h-4 w-4 mr-1" />
                    <span class="text-black text-sm font-semibold">{{ $button1Text }}</span>
                </button>
            </form>
        @elseif (!empty($button1Link))
            <a href="{{ $button1Link }}" class="px-3 py-2 rounded flex items-center justify-center" style="background: -webkit-linear-gradient(top, #ededed 0%, #c4c4c4 100%);">
                <img src="{{ asset($button1Image) }}" alt="Button 1" class="h-4 w-4 mr-1" />
                <span class="text-black text-sm font-semibold">{{ $button1Text }}</span>
            </a>
        @endif

        @if (!empty($button2Action))
            <form action="{{ $button2Action }}" method="POST">
                @csrf
                <button type="submit" class="px-3 py-2 rounded flex items-center justify-center" style="background: -webkit-linear-gradient(top, #ededed 0%, #c4c4c4 100%);">
                    <img src="{{ asset($button2Image) }}" alt="Button 2" class="h-4 w-4 mr-1" />
                    <span class="text-black text-sm font-semibold">{{ $button2Text }}</span>
                </button>
            </form>
        @elseif (!empty($button2Link))
            <a href="{{ $button2Link }}"
                @if (!empty($button2OnClick)) onclick="{{ $button2OnClick }}" @endif
                class="px-3 py-2 rounded flex items-center justify-center"
                style="background: -webkit-linear-gradient(top, #ededed 0%, #c4c4c4 100%);">
                    <img src="{{ asset($button2Image) }}" alt="Button 2" class="h-4 w-4 mr-1" />
                    <span class="text-black text-sm font-semibold">{{ $button2Text }}</span>
            </a>
        @endif
    </div>
</div>
