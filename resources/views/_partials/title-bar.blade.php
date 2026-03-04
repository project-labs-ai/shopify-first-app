<ui-title-bar title="@yield('title')">
    <button variant="primary" onclick="if(!this.disabled){this.disabled=true;document.getElementById('configure-modal').showModal();this.disabled=false;}">Configure Theme</button>
    @yield('title-bar-actions')
</ui-title-bar>
