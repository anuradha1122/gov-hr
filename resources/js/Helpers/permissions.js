export function can(auth, permission) {
    return auth?.user?.permissions?.includes(permission) ?? false;
}

export function hasRole(auth, role) {
    return auth?.user?.roles?.includes(role) ?? false;
}

export function canAny(auth, permissions = []) {
    return permissions.some((permission) => can(auth, permission));
}

export function canAll(auth, permissions = []) {
    return permissions.every((permission) => can(auth, permission));
}
