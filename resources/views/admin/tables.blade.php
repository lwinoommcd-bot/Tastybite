@extends('layouts.admin')

@section('title', 'Data Table - TastyBite Admin')
@section('header_title', 'Data Table')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-sm text-zinc-500">Records</p>
            <h2 class="mt-1 text-2xl font-semibold tracking-tight">Data Table</h2>
        </div>
        <a href="{{ route('admin.forms') }}"
            class="inline-flex items-center justify-center rounded-xl bg-zinc-900 px-4 py-2.5 text-sm font-medium text-white hover:bg-zinc-800">
            Add New
        </a>
    </div>

    <section class="overflow-hidden rounded-2xl border border-zinc-200 bg-white">
        <div class="flex flex-col gap-3 border-b border-zinc-200 p-4 sm:flex-row">
            <input class="w-full rounded-xl border border-zinc-300 px-3 py-2.5 text-sm outline-none focus:border-zinc-500 sm:max-w-xs"
                placeholder="Search records...">
            <select class="rounded-xl border border-zinc-300 px-3 py-2.5 text-sm outline-none focus:border-zinc-500">
                <option>All status</option>
                <option>Active</option>
                <option>Pending</option>
            </select>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-zinc-50 text-left text-zinc-500">
                    <tr>
                        <th class="px-5 py-3 font-medium"><input type="checkbox" class="rounded border-zinc-300"></th>
                        <th class="px-5 py-3 font-medium">Name</th>
                        <th class="px-5 py-3 font-medium">Email</th>
                        <th class="px-5 py-3 font-medium">Status</th>
                        <th class="px-5 py-3 font-medium">Created</th>
                        <th class="px-5 py-3 text-right font-medium">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100">
                    <tr>
                        <td class="px-5 py-4"><input type="checkbox" class="rounded border-zinc-300"></td>
                        <td class="px-5 py-4 font-medium">Ava Smith</td>
                        <td class="px-5 py-4 text-zinc-500">ava@example.com</td>
                        <td class="px-5 py-4"><span class="rounded-full bg-emerald-50 px-2.5 py-1 text-xs text-emerald-700">Active</span></td>
                        <td class="px-5 py-4 text-zinc-500">Sep 20, 2026</td>
                        <td class="px-5 py-4 text-right"><a href="{{ route('admin.forms') }}" class="font-medium hover:underline">Edit</a></td>
                    </tr>
                    <tr>
                        <td class="px-5 py-4"><input type="checkbox" class="rounded border-zinc-300"></td>
                        <td class="px-5 py-4 font-medium">Liam Chen</td>
                        <td class="px-5 py-4 text-zinc-500">liam@example.com</td>
                        <td class="px-5 py-4"><span class="rounded-full bg-amber-50 px-2.5 py-1 text-xs text-amber-700">Pending</span></td>
                        <td class="px-5 py-4 text-zinc-500">Sep 19, 2026</td>
                        <td class="px-5 py-4 text-right"><a href="{{ route('admin.forms') }}" class="font-medium hover:underline">Edit</a></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="flex items-center justify-between border-t border-zinc-200 p-4 text-sm">
            <p class="text-zinc-500">Showing 1–2 of 20</p>
            <div class="flex gap-2">
                <button class="rounded-xl border border-zinc-300 px-3 py-2 hover:bg-zinc-50">Previous</button>
                <button class="rounded-xl border border-zinc-300 px-3 py-2 hover:bg-zinc-50">Next</button>
            </div>
        </div>
    </section>
</div>
@endsection