<x-layouts.base :title="$project->name">
    <div class="mb-6">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl md:text-3xl font-bold">{{ $project->name }}</h1>
                <p class="text-gray-600 mt-1">รายการห้องทั้งหมด พร้อมสถานะ</p>
            </div>
            <a href="{{ route('front.home') }}" class="text-sm font-medium text-brand-600 hover:underline">← กลับหน้าโครงการ</a>
        </div>
    </div>

    <form method="GET" class="bg-white border rounded-2xl p-4 mb-6">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm text-gray-700 mb-1">ค้นหา</label>
                <input type="text" name="search" value="{{ request('search') }}"
                       class="w-full rounded-xl border-gray-300 focus:border-brand-400 focus:ring-brand-400"
                       placeholder="หมายเลขห้อง / ชั้น ...">
            </div>
            <div>
                <label class="block text-sm text-gray-700 mb-1">สถานะ</label>
                <select name="status" class="w-full rounded-xl border-gray-300 focus:border-brand-400 focus:ring-brand-400">
                    <option value="">ทั้งหมด</option>
                    <option value="available"   @selected(request('status')==='available')>ห้องว่าง</option>
                    <option value="unavailable" @selected(request('status')==='unavailable')>ห้องไม่ว่าง</option>
                    <option value="other"       @selected(request('status')==='other')>อื่น ๆ</option>
                </select>
            </div>
            <div class="md:col-span-2 flex items-end">
                <button class="px-4 py-2 rounded-xl bg-brand-500 text-white hover:bg-brand-600">กรอง</button>
                <a href="{{ route('front.project', $project) }}" class="ml-2 px-4 py-2 rounded-xl border">ล้าง</a>
            </div>
        </div>
    </form>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-6">
        @forelse ($rooms as $r)
            <div class="rounded-2xl bg-white border hover:shadow transition p-5">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold">ห้อง {{ $r->number }}</h3>
                    <x-status-badge :status="$r->status"/>
                </div>
                <div class="mt-2 text-sm text-gray-600">ชั้น: {{ $r->floor ?? '-' }}</div>
                <div class="mt-1 text-sm text-gray-600">พื้นที่: {{ $r->area ? number_format($r->area,2) . ' ตร.ม.' : '-' }}</div>
                <div class="mt-1 text-sm text-gray-600">ราคา: {{ $r->price ? number_format($r->price,2) . ' บาท' : '-' }}</div>
                @if($r->notes)
                    <p class="mt-3 text-sm text-gray-700 line-clamp-3">{{ $r->notes }}</p>
                @endif
            </div>
        @empty
            <div class="col-span-full text-gray-500">ยังไม่มีห้องในโครงการนี้</div>
        @endforelse
    </div>

    <div class="mt-6">
        {{ $rooms->links() }}
    </div>
</x-layouts.base>
