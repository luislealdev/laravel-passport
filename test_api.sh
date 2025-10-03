#!/bin/bash

echo "Testing Laravel Passport API..."
echo ""

# Test API availability
echo "1. Testing API route availability..."
curl -s -o /dev/null -w "%{http_code}" http://127.0.0.1:8000/api/auth/register

echo ""
echo ""

# Test register endpoint
echo "2. Testing register endpoint..."
curl -X POST http://127.0.0.1:8000/api/auth/register \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "name": "Test User API",
    "email": "testapi@example.com", 
    "password": "password123",
    "password_confirmation": "password123"
  }' | python3 -m json.tool 2>/dev/null || echo "Response not JSON"

echo ""
echo ""

# Test login endpoint  
echo "3. Testing login endpoint with existing user..."
curl -X POST http://127.0.0.1:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "email": "admin@example.com",
    "password": "password",
    "scopes": ["read-movies", "write-movies", "delete-movies", "admin"]
  }' | python3 -m json.tool 2>/dev/null || echo "Response not JSON"