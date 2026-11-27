import CategoryController from './CategoryController';
import CollectionController from './CollectionController';
import PromoController from './PromoController';
import SalesReportController from './SalesReportController';
import AdminCartController from './AdminCartController';
import ReviewController from './ReviewController';
import RestoreController from './RestoreController';
import AdminUserController from './AdminUserController';
import OrderController from './OrderController';
import OrderShippingController from './OrderShippingController';
import HomepageController from './HomepageController';
import StoreSettingsController from './StoreSettingsController';
import DashboardController from './DashboardController';
import ProductController from './ProductController';
const Admin = {
    CategoryController: Object.assign(CategoryController, CategoryController),
    CollectionController: Object.assign(
        CollectionController,
        CollectionController,
    ),
    PromoController: Object.assign(PromoController, PromoController),
    SalesReportController: Object.assign(
        SalesReportController,
        SalesReportController,
    ),
    AdminCartController: Object.assign(
        AdminCartController,
        AdminCartController,
    ),
    ReviewController: Object.assign(ReviewController, ReviewController),
    RestoreController: Object.assign(RestoreController, RestoreController),
    AdminUserController: Object.assign(
        AdminUserController,
        AdminUserController,
    ),
    OrderController: Object.assign(OrderController, OrderController),
    OrderShippingController: Object.assign(
        OrderShippingController,
        OrderShippingController,
    ),
    HomepageController: Object.assign(HomepageController, HomepageController),
    StoreSettingsController: Object.assign(
        StoreSettingsController,
        StoreSettingsController,
    ),
    DashboardController: Object.assign(
        DashboardController,
        DashboardController,
    ),
    ProductController: Object.assign(ProductController, ProductController),
};

export default Admin;
