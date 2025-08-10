<div class="flex flex-col min-h-screen">
    {{-- Header --}}
    <div>
        <flux:heading size="xl" level="1">{{ __('Chatbot') }}</flux:heading>
        <flux:subheading size="lg" class="mb-6">{{ __('Hi I am your online chatbot') }}</flux:subheading>
        <flux:separator variant="subtle" />
    </div>

    {{-- Chat messages area --}}
    <div id="chat-box" class="flex-1 overflow-y-auto p-4 flex flex-col gap-2">
        @foreach($history as $chat)
            <div class="flex flex-col justify-between gap-5">
                <div class="flex flex-row justify-end">
                    <div class="flex flex-col items-end gap-2">
                        <flux:label class="mt-2">{{ Auth::user()->name }}</flux:label>
                        <div class="w-fit rounded-4xl p-2 border-2 text-end">{{ $chat['q'] }}</div>
                    </div>
                </div>
                <div class="flex justify-start">
                    <div class="flex flex-col gap-2 justify-end">
                        <flux:label class="mt-2">KaStorya Bot</flux:label>
                        <div class="w-fit rounded-4xl p-2 border-2 text-start">{{ $chat['a'] }}</div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div wire:loading class="text-sm flex flex-row  mb-4  gap-2 text-gray-500 ">
        <div>KaStorya Bot is thinking...</div>
        <div> <flux:icon.loading class="w-4 h-4" /></div>

    </div>
    {{-- Sticky typing indicator + input --}}
    <div class="border-t sticky bottom-0  p-4 flex flex-col gap-2">

        <form wire:submit.prevent="submit" class="flex gap-2">
            <flux:input class="flex-1" wire:model="prompt" />
            <flux:button type="submit">Send</flux:button>
        </form>
    </div>
</div>
