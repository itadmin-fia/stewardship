# Authorization Errors
1. Authorize.php -> getModel : If this returns null, the model, route and permission name don't match and the model wasn't found. This will cause unauthorized errors.
2. Gate.php -> raw : If the arguments passed in here are null, the model wasn't found and you will always get 403 Unauthorized.
3. Verify that these match: 
 - The Model name (XeroAccount)
 - The Controller name (XeroAccountController)
 - The policy name (XeroAccountPolicy)
 - In web.php -> \admin\xero_accounts\{xero_account} the route variable {xero_account} must match the model name assuming the _ is removed and at the split made camelcase.
 - The permission (xero_account) this should match the variable name exactly in web.php. 