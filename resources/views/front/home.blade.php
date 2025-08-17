<x-layouts.base :title="'เลือกโครงการ'">
    <div class="mb-6">
        <h1 class="text-2xl md:text-3xl font-bold">เลือกโครงการ</h1>
        <p class="text-gray-600 mt-2">เลือกโครงการเพื่อดูรายการห้องทั้งหมด และสถานะห้อง</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @forelse ($projects as $p)
            <a href="{{ route('front.project', $p) }}"
               class="group rounded-2xl bg-white border hover:border-brand-200 hover:shadow-md transition p-5 flex flex-col">
                <div class="flex-1">
                    <div class="text-sm text-gray-500">รหัส: {{ $p->code }}</div>
                    <h2 class="mt-1 text-lg font-semibold group-hover:text-brand-600">{{ $p->name }}</h2>
                    @if($p->address)
                        <div class="mt-2 text-sm text-gray-600">{{ $p->address }}</div>
                    @endif
                    @if($p->description)
                        <p class="mt-3 text-sm text-gray-700 line-clamp-3">{{ $p->description }}</p>
                    @endif
                </div>
                <div class="mt-4">
                    <span class="text-xs text-gray-500">สถานะ:</span>
                    <span class="ml-1 inline-flex items-center text-xs font-medium {{ $p->active ? 'text-emerald-700' : 'text-rose-700' }}">
                        {{ $p->active ? 'เปิดขาย' : 'ปิด' }}
                    </span>
                </div>
            </a>
        @empty
            <div class="col-span-full text-gray-500">ยังไม่มีโครงการ</div>
        @endforelse
    </div>
</x-layouts.base>
