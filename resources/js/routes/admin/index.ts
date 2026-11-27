import categories from './categories';
import collections from './collections';
import promos from './promos';
import reports from './reports';
import carts from './carts';
import reviews from './reviews';
import orders from './orders';
import restore from './restore';
import users from './users';
import homepage from './homepage';
import settings from './settings';
import products from './products';
const admin = {
    categories: Object.assign(categories, categories),
    collections: Object.assign(collections, collections),
    promos: Object.assign(promos, promos),
    reports: Object.assign(reports, reports),
    carts: Object.assign(carts, carts),
    reviews: Object.assign(reviews, reviews),
    orders: Object.assign(orders, orders),
    restore: Object.assign(restore, restore),
    users: Object.assign(users, users),
    homepage: Object.assign(homepage, homepage),
    settings: Object.assign(settings, settings),
    products: Object.assign(products, products),
};

export default admin;
