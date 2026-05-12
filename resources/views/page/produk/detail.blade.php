<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Product Detail') }}
        </h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="mb-4">
                        <a href="{{ route('products.index') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg bg-gray-900 text-white text-sm font-medium no-underline hover:opacity-80 transition-all">Back to list</a>
                        <div class="flex gap-4 py-9">
                            <a href="{{ route('variants.index') }}"
                                class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg bg-gray-900 text-white text-sm font-medium no-underline hover:opacity-80 transition-all">
                                Add Variant
                            </a>
                            <a href="{{ route('image.index') }}"
                                class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg bg-gray-900 text-white text-sm font-medium no-underline hover:opacity-80 transition-all">
                                Add Images
                            </a>
                            <a href="{{ route('size.index', ['product_id' => $data->id]) }}"
                                class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg bg-gray-900 text-white text-sm font-medium no-underline hover:opacity-80 transition-all">
                                Add Size
                            </a>
                        </div>
                        <!-- FOTO -->
                        <div class="flex flex-wrap gap-4 mb-4">
                            @forelse($data->images as $img)
                            <div class="flex flex-col items-start">
                                <div class="relative">
                                    <img src="{{ $img->image_url }}"
                                        class="w-64 h-64 object-cover rounded-xl border shadow-sm hover:scale-105 transition cursor-pointer" />
                                    @if($img->is_primary)
                                    <span class="absolute top-2 left-2 bg-green-500 text-white text-xs font-medium px-2 py-0.5 rounded-full">
                                        Primary
                                    </span>
                                    @endif
                                </div>
                            </div>
                            @empty
                            <p>-</p>
                            @endforelse
                        </div>
                        <!-- NAMA PRODUK -->
                        <h3 class="text-lg font-semibold">{{ $data->name ?? '-' }}</h3>
                        <!-- PRICE -->
                        <p class="mt-2 font-medium">
                            Price: Rp. {{ $data->base_price ?? '-' }}
                        </p>
                        <div class="flex items-start gap-3 mt-2">
                            @if($data->brand->logo)
                            <div class="w-12 h-12 rounded-full overflow-hidden border border-gray-200 shadow-sm flex-shrink-0">
                                <img src="{{ asset('logo/' . $data->brand->logo) }}"
                                    class="w-full h-full object-cover" />
                            </div>
                            @endif
                            <div class="flex flex-col">
                                <p class="text-lg font-semibold text-gray-600">
                                    {{ $data->brand->name ?? '-' }}
                                </p>
                                <p class="text-xs text-gray-400 mt-1">
                                    {{ $data->brand->description ?? '-' }}
                                </p>
                            </div>
                        </div>
                        <!-- DESKRIPSI -->
                        <p class="mt-2 text-gray-700">
                            {{ $data->description ?? '-' }}
                        </p>
                        <!-- STATUS -->
                        <p class="mt-1">
                            Status: {{ $data->is_active ? 'Aktif' : 'Tidak Aktif' }}
                        </p>
                        <!-- category -->
                        <p class="mt-1">
                            Category: {{ $data->category->name ?? '-' }}
                        </p>
                        <!-- VARIANT -->
                        <div class="mt-4">
                            <p class="font-semibold">Variants</p>
                            <ul class="list-disc pl-5">
                                @forelse($data->variants as $variant)
                                <li>
                                    Color: {{ $variant->color_name ?? '-' }} |
                                    {{ $variant->color_code ?? '-' }}
                                </li>
                                @empty
                                <li>-</li>
                                @endforelse
                            </ul>

                            <!-- SIZE -->
                            <p class="mt-3 font-semibold">Sizes</p>
                            <ul class="list-disc pl-5">
                                @forelse($sizes as $vs)
                                <li>{{ $vs->size_name ?? '-' }}</li>
                                @empty
                                <li>-</li>
                                @endforelse
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>


</x-app-layout>