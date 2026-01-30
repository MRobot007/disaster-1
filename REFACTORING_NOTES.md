# Refactoring Changes

## Summary
I have refactored the application to enforce strict role separation and user flows as requested.

## Key Changes

1.  **Strict Routing** (in `frontend/src/App.jsx`):
    -   **/user**: `/user/login` → `/user/emergency` → `/user/status` (User only).
    -   **/admin**: `/admin/login` → `/admin/dashboard` (Admin only).
    -   **/evacuator**: `/evacuator/login` → `/evacuator/tasks` (Evacuator only).

2.  **Emergency Screen Refactor**:
    -   Renamed `EmergencyHome` to `EmergencyScreen`.
    -   Removed "Calculated Priority" display and "People Affected" inputs.
    -   Is now exclusively protected under `/user/emergency`.
    -   Submitting a report now redirects to `/user/status`.

3.  **Security**:
    -   Added `frontend/src/components/ProtectedRoute.jsx` that checks session and role on every protected route.
    -   Unauthenticated or wrong-role access attempts immediately redirect to the appropriate Login.

4.  **UI/UX**:
    -   Added `frontend/src/pages/StatusScreen.jsx` for confirmation messages.
    -   Updated `Login` to lock the role when accessed via role-specific URLs (e.g., `/admin/login` only logs in admins).
    -   Updated Logout buttons in Dashboards and Screens to properly clear session and redirect.

## Note
Since the backend is currently down (missing PHP), the `checkSession` calls in `ProtectedRoute` will fail, likely redirecting you to Login. Once the backend is running, the flows will work as intended.
