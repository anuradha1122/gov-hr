# GovHR Sri Lanka

## Project Description

GovHR Sri Lanka is a secure web-based Human Resource Management and Leave Management System designed for Sri Lankan government institutions.

The system manages government office structures, office sections, persons, government officials, public services, service grades, office assignments, position appointments, user accounts, roles, permissions, and future leave management workflows.

The first phase focuses on HRM. The second phase focuses on leave management.

---

## Technology Stack

| Area | Technology |
|---|---|
| Backend | Laravel |
| Frontend | React with Inertia.js |
| Database | MySQL |
| Authentication | Laravel Breeze |
| Authorization | Spatie Laravel Permission |
| Styling | Tailwind CSS |
| Security | UUID routing, encrypted fields, audit logs |

---

## Sri Lankan Public Administration Structure

The system supports the following government office levels:

1. Grama Niladhari Office
2. Divisional Secretariat
3. District Secretariat
4. Provincial Council
5. Ministry / Line Ministry

The system must support both normal hierarchical reporting and special direct office-to-office communication.

Examples:

- Grama Niladhari Office to Divisional Secretariat
- Grama Niladhari Office directly to District Secretariat
- District Secretariat to Provincial Council
- Ministry directly to District Secretariat
- Ministry to Provincial Council

---

## Main Phase 1 Modules

1. Authentication
2. Roles and permissions
3. Office levels
4. Offices
5. Office sections
6. Office relationships
7. Services
8. Service grades
9. Positions
10. Persons
11. Government officials
12. Service appointment history
13. Grade history
14. Office assignment history
15. Position appointment history
16. HR reports
17. Audit logs

---

## Main Phase 2 Modules

1. Leave types
2. Leave entitlements
3. Leave requests
4. Leave approval workflow
5. Leave balances
6. Leave reports

---

## Security Principles

1. Use auto-increment IDs internally.
2. Use UUIDs in URLs.
3. Do not expose database IDs in frontend routes.
4. Encrypt sensitive personal information.
5. Use hash columns for exact searching of encrypted values such as NIC.
6. Use role-based and permission-based access control.
7. Maintain audit logs for important changes.
8. Use soft deletes or status-based deactivation for master data.
