<x-layouts.grocery-layout>
   <main>
       <x-actions.list-banner />
       <x-actions.list-category />
       <x-actions.list-product />
       <x-actions.list-product-by-order />
       <x-actions.list-product-by-sale-off />
       @include('grocery.components.comment')
       @include('grocery.components.service')
   </main>
</x-layouts.grocery-layout>
