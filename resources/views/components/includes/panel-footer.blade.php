<footer class="mx-auto border-t border-gray-200 shadow">
    <hr class="border-gray-200 sm:mx-auto dark:border-gray-700" />
    <div class="w-full mx-auto pt-2 pb-4 lg:pt-3 lg:pb-6 text-sm text-gray-500 text-center dark:text-gray-400">
        © {{CREATING_APP_YEAR}} - {{now()->year}} Powered by <a href="{{CREATING_APP_URL}}" title="visit {{CREATING_APP_URL}} site" class="hover:underline">{{CREATING_APP_NAME}} v{{env('APP_VERSION')}}</a>
    </div>
</footer>
