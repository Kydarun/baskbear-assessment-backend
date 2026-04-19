# Bask Bear Coffee Assessment App

A premium coffee ordering application built with Flutter, following modern clean architecture principles and robust state management.

Flutter app repository: [https://github.com/Kydarun/baskbear-assessment-app](https://github.com/Kydarun/baskbear-assessment-app)

Laravel backend repository: [https://github.com/Kydarun/baskbear-assessment-backend](https://github.com/Kydarun/baskbear-assessment-backend)

## Architecture & Design Patterns

The application follows a **Feature-based Clean Architecture** (or MVVM). This approach ensures high modularity, scalability, and ease of testing by grouping code by business features rather than technical layers.

### Feature-Based Structure
Each feature in `lib/features/` follows a standardized layered approach to ensure separation of concerns:

- **`data/`**: The infrastructure layer of the feature.
  - **`models/`**: Defines the data schema. We use `Freezed` for equality, immutability, and `fromJson/toJson` boilerplate.
  - **`repositories/`**: Handles data logic and API communication. It converts raw `Dio` responses into usable Domain Models.
- **`presentation/`**: The UI layer of the feature.
  - **`providers/`**: The "Brain" of the UI. Contains Riverpod Notifiers that manage state logic (e.g., cart calculations, selection states).
  - **`screens/`**: High-level Page widgets that occupy the entire viewport. They typically listen to providers and manage the primary layout.
  - **`widgets/`**: Reusable component pieces (e.g., `checkout_sections.dart`) used to build out the screens.

### State Management
We use **Riverpod 3.x** with the **`riverpod_annotation`** system. 
- **Code Generation**: Most providers are generated using `build_runner`, ensuring type safety and reducing boilerplate.
- **Asynchronous Data**: `FutureProvider` and `StreamProvider` are used to handle API states (Loading, Data, Error) gracefully.
- **Global Orchestration**: Cross-feature state (e.g., active navigation index or cart synchronization) is handled via centralized providers.

---

## App Project Structure

```text
lib/
├── core/                 # App-wide constants, themes, and API services
├── features/             # Business modules
│   ├── address/          # Delivery address management
│   ├── auth/             # Authentication & Guest login flow
│   ├── cart/             # Shopping cart logic & Checkout sections
│   ├── home/             # Main navigation & MainScreen
│   ├── order/            # Active tracking, History & Details
│   ├── outlet/           # Geographic session (Country/Outlet gating)
│   ├── product/          # Categories & Product details
│   ├── profile/          # User settings & Profile management
│   └── promotions/       # Voucher & Discount systems
├── l10n/                 # Internationalization (EN & TH)
└── main.dart             # Custom gates & Entry point
```

---

## Implemented Features

- **Internationalization (i18n)**: Full support for English and Thai locales using `.arb` files.
- **Onboarding & Gating**: Mandatory selection of Country and Outlet before accessing the main menu to ensure region-specific pricing and availability.
- **Shopping Cart & Checkout**:
  - Add to cart with modifier selections.
  - Voucher system with minimum spend validation.
  - Multiple payment method options (Credit Card, e-Wallet, FPX).
- **Order Management**:
  - **Active Tracking**: A dedicated home navigation tab that displays the status of the most recent ongoing order.
  - **Order History**: A complete list of past transactions accessible via the profile.
  - **Map Redirect**: Integration with native Maps (iOS/Android) to locate outlets or delivery addresses.

---

## Backend Engineering & Architecture

The backend is built as a highly scalable, multi-tenant capable API service using **Laravel 13.x** and **Filament 5.x**. It is designed to handle multi-regional business logic with a focus on data integrity and high performance.

### Database Design Strategy

The schema is built to support international expansion from day one:
- **Localized Content Architecture**: We utilize a split-table strategy (`astrotomic/laravel-translatable`). Pure data (SKUs, timestamps, prices) resides in the parent tables, while all localized content (Names, Descriptions, Addresses) is stored in secondary translation tables to ensure 3NF compliance.
- **Geospatial Intelligence**: Store locations are stored using the **MySQL `POINT`** spatial data type. This allows for precise proximity calculations and native GIS indexing, which is far more performant than standard float-based coordinates.
- **Regional Pricing Matrix**: Rather than hardcoding currency conversion, the system uses a **Price Mapping Pattern**. Each product is linked to a `Country` through a `ProductPrice` model, allowing for region-specific pricing, availability toggles, and tax calculations.

### API & Engineering Standards

- **Versioned API (v1)**: All endpoints are encapsulated under a versioned namespace to ensure backward compatibility and smooth frontend transitions.
- **Header-Based Localization**: The backend dynamically switches language contexts based on the `Accept-Language` header, serving either English or Thai data across all JSON responses.
- **Atomic Checkout Logic**: The order creation process is wrapped in robust **DB Transactions**. It performs a triple-point validation (Stock availability at outlet -> Regional price validation -> Voucher spend eligibility) before finalizing any transaction.
- **Resource Encapsulation**: We use **API Resources** to decouple the database layer from the JSON output, ensuring sensitive data (like binary coordinates or internal IDs) is never exposed to the client.

### Custom Admin Dashboard (Filament)

The admin panel is not a standard CRUD; it has been heavily customized for specialized workflows:
- **Dynamic Translation Tabs**: A custom `TranslationHelper` utility dynamically generates UI tabs for all supported locales defined in the config.
- **Form Hydration Traits**: Implemented custom Traits (`HasTranslatableEditRecord`) to manually hydrate nested translation data into the Filament forms, solving standard data-binding limitations.
- **Geographical Input Transformation**: Binary GIS data is automatically transformed into human-readable Latitude/Longitude inputs for admins and reconstructed back into binary `POINT` format upon saving.
- **URL**: `http://localhost:8000/admin`
- **Email**: `admin@example.com`
- **Password**: `password`

---

## ⏳ Future Improvements (Unimplemented)

The following features were identified as part of the assessment requirements but were not implemented due to time constraints:

1. **Voucher Stacking**: Currently, vouchers are applied at the order level. The architectural plan is to support item-level voucher stacking, where specific vouchers can be applied to individual products within a single order.
2. **Real-time Order Updates**: Implement WebSocket integration using Laravel Echo/Pusher to broadcast order status changes (e.g., "Ready for Collection") directly to the app without requiring manual refresh.
3. **Advanced Delivery Scheduling**: Allow customers to select specific delivery time slots with robust Timezone handling to support regional shifts.
4. **Product Search**: Integrate a searchable top bar in the menu screen to allow users to quickly filter coffee products by keyword.
5. **Laravel Service Layer**: Refactor backend controller logic into dedicated `Service` classes to ensure proper **Separation of Concerns**. This architecture also facilitates offloading long-running tasks to **Laravel Background Jobs** for asynchronous processing and real-time status updates via WebSockets.
6. **Offline Support & Caching**: Implement local persistence using `Hive` or `Isar` to allow the app to operate in offline mode and provide a faster initial load experience by caching recent menu data and orders.

---

## 🛠 Tech Stack

- **Flutter**: App Framework
- **Riverpod**: State Management
- **Dio**: HTTP Client with interceptors
- **Freezed & JSON Serializable**: Data modeling
- **Google Maps Flutter**: Visual store selection
- **URL Launcher**: Native app redirection
- **Flutter Hooks**: Optimized widget lifecycle management (where applicable)
- **Backend**: Laravel Framework 13.x (Latest Stable)
- **Dashboard**: Filament 5 (TALL Stack)
- **Database**: MySQL 8.0+ (Spatial Extensions enabled)
- **Authentication**: Laravel Sanctum (Stateful & Token-based)
- **Localization**: Astrotomic Translatable

---

## 💡 Development Rationale & Decisions

- **Design Inspiration**: The UI and UX patterns are heavily inspired by **ZusCoffee**, prioritizing a clean, image-forward menu and a highly accessible order tracking view.
- **State Management Choice**: **Riverpod** was chosen due to my personal development journey starting with *Provider* and evolving into Riverpod's more robust, compile-safe environment. I opted for Riverpod over BloC or GetX as it aligns best with my current technical confidence and provides superior integration with asynchronous data fetching.
- **Multi-Country Implementation**: Localization is handled through a coordinated effort between the frontend and backend:
  - **Frontend**: Flutter Riverpod manages the local state, while `Accept-Language` headers are sent with every request.
  - **Backend**: We use the `astrotomic/laravel-translatable` package to serve localized product titles and descriptions based on the client's locale.
- **Offline Strategy**: While standard for production-grade apps, local caching and offline synchronization were omitted in this version due to time constraints. The app currently relies on live data fetching for all core features.

## ☁️ Infrastructure & CI/CD

To ensure production-grade scalability and reliability, the following cloud architecture and deployment strategy are established:

### AWS Architecture
- **Compute**: **ECS with Fargate** for serverless, high-speed scaling without managing underlying EC2 instances.
- **Load Balancing**: **Application Load Balancer (ALB)** to distribute traffic efficiently across service tasks.
- **Database**: **Amazon RDS** for high data integrity, automated backups, and resilient read replicas.
- **Caching**: **AWS Valkey** for high-performance in-memory caching.
- **Storage**: **Amazon S3** for persistent storage of all uploaded product images and media files.
- **Container Registry**: **Amazon ECR** to host secure Docker images.

### CI/CD Workflow
- **Branching Strategy**: The repository uses a three-tier branching model: `dev` (development), `staging` (pre-production), and `prod` (production).
- **Automated Deployment**:
  1. **GitHub Actions**: Every push to the respective branches triggers a GitHub Action to build and push the Docker image to **ECR**.
  2. **AWS Deployment**: The workflow automatically updates the **ECS Task Definition** with the latest image and triggers a deployment to the targeted cluster environment.

---

## 🛠 Setup & Running

1. **Install Dependencies**:
   ```bash
   flutter pub get
   ```

2. **Run Build Runner**:
   ```bash
   dart run build_runner build --delete-conflicting-outputs
   ```

3. **Run the App**:
   ```bash
   flutter run
   ```
