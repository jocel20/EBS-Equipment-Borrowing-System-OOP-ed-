<div class="container my-4">
    <h2>System Settings</h2>
    <div class="mb-4">
        <h5>Roles & Permissions</h5>
        <button class="btn btn-primary mb-2">Add Role</button>
        <ul class="list-group">
            <li class="list-group-item">Student</li>
            <li class="list-group-item">IT Coordinator</li>
            <li class="list-group-item">Director</li>
        </ul>
    </div>
    <div class="mb-4">
        <h5>Notification Preferences</h5>
        <form>
            <div class="form-check">
                <input type="checkbox" class="form-check-input" id="emailNotifications">
                <label for="emailNotifications" class="form-check-label">Enable Email Notifications</label>
            </div>
        </form>
    </div>
    <div>
        <h5>Update Profile</h5>
        <form>
            <div class="mb-3">
                <label for="adminName" class="form-label">Name</label>
                <input type="text" id="adminName" class="form-control">
            </div>
            <div class="mb-3">
                <label for="adminEmail" class="form-label">Email</label>
                <input type="email" id="adminEmail" class="form-control">
            </div>
            <div class="mb-3">
                <label for="adminPassword" class="form-label">Password</label>
                <input type="password" id="adminPassword" class="form-control">
            </div>
            <button type="submit" class="btn btn-primary">Save Changes</button>
        </form>
    </div>
</div>