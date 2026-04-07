<x-app-layout>
    <x-slot name="header">
        <div class="py-6 px-6 rounded-2xl shadow"
             style="background: linear-gradient(90deg, #E8D9FF, #D6EEFF);">
            <h1 class="text-3xl font-extrabold" style="color:#3b2aa3;">💬 Care Assistant</h1>
            <p class="text-sm mt-1" style="color:#155e75;">
                Ask for simple flower care tips — this assistant is rule-based (prototype).
            </p>
        </div>
    </x-slot>

    <div class="py-10 px-4 max-w-6xl mx-auto" style="background-color:#FFF6BF; min-height:100vh;">

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            {{-- LEFT: Illustration + examples --}}
            <div class="lg:col-span-1">
                <div class="rounded-2xl shadow-lg overflow-hidden" style="background-color:#E8D9FF;">
                    <div class="p-5" style="background-color:#D6EEFF;">
                        <img
                            src="{{ asset('images/care/bot.svg') }}"
                            alt="Care assistant bot illustration"
                            class="w-full h-56 object-contain"
                        />
                    </div>

                    <div class="p-6">
                        <h2 class="text-xl font-extrabold" style="color:#3b2aa3;">Try asking</h2>
                        <ul class="mt-3 text-sm list-disc pl-5" style="color:#4b3a99;">
                            <li>“How can I make flowers last longer?”</li>
                            <li>“Rose care”</li>
                            <li>“How often should I change the water?”</li>
                            <li>“Tulips drooping”</li>
                            <li>“Orchid watering”</li>
                        </ul>

                        <div class="mt-5 p-4 rounded-2xl shadow" style="background-color:#FFF6BF;">
                            <div class="font-bold" style="color:#155e75;">Note</div>
                            <div class="text-sm mt-1" style="color:#155e75;">
                                This is not AI/NLP — it uses simple keyword rules and knowledge tips.
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- RIGHT: Chat --}}
            <div class="lg:col-span-2">
                <div class="rounded-2xl shadow-lg overflow-hidden" style="background-color:#E8D9FF;">
                    <div class="p-5" style="background-color:#D6EEFF;">
                        <div class="font-extrabold text-lg" style="color:#155e75;">Chat</div>
                        <div class="text-sm" style="color:#155e75;">Ask a question and get quick care tips.</div>
                    </div>

                    <div class="p-6 space-y-3" style="background-color:#FFF6BF; min-height:420px;">
                        @forelse($history as $msg)
                            @if($msg['role'] === 'user')
                                <div class="flex justify-end">
                                    <div class="max-w-[85%] p-4 rounded-2xl shadow"
                                         style="background-color:#E8D9FF;">
                                        <div class="text-xs font-bold" style="color:#3b2aa3;">You</div>
                                        <div class="mt-1" style="color:#4b3a99;">{{ $msg['text'] }}</div>
                                    </div>
                                </div>
                            @else
                                <div class="flex justify-start">
                                    <div class="max-w-[85%] p-4 rounded-2xl shadow"
                                         style="background-color:#D6EEFF;">
                                        <div class="text-xs font-bold" style="color:#155e75;">Assistant</div>
                                        <div class="mt-1" style="color:#155e75;">{{ $msg['text'] }}</div>
                                    </div>
                                </div>
                            @endif
                        @empty
                            <div class="p-5 rounded-2xl shadow" style="background-color:#D6EEFF;">
                                <div class="font-bold" style="color:#155e75;">Welcome 🌸</div>
                                <div class="mt-1" style="color:#155e75;">
                                    Ask something like “rose care” or “change water”.
                                </div>
                            </div>
                        @endforelse
                    </div>

                    <div class="p-5" style="background-color:#E8D9FF;">
                        <form method="POST" action="{{ route('shop.care.ask') }}" class="flex gap-2">
                            @csrf
                            <input
                                name="message"
                                required
                                maxlength="300"
                                placeholder="Type your question..."
                                class="flex-1 rounded-xl border-0 shadow px-4 py-3"
                                style="background-color:#FFF6BF;"
                            >
                            <button
                                type="submit"
                                class="px-5 py-3 rounded-xl text-white font-extrabold"
                                style="background-color:#5A4FCF;"
                            >
                                Send
                            </button>
                        </form>

                        <form method="POST" action="{{ route('shop.care.clear') }}" class="mt-3">
                            @csrf
                            <button type="submit" class="underline font-semibold" style="color:#155e75;">
                                Clear chat
                            </button>
                        </form>
                    </div>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>