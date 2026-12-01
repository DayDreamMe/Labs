import os
import time
import traceback
import urllib.request

os.environ["SE_OFFLINE"] = "true"

from selenium import webdriver
from selenium.webdriver.firefox.options import Options
from selenium.webdriver.firefox.service import Service

APP_URL = "http://app"
GECKODRIVER_PATH = "/usr/local/bin/geckodriver"
FIREFOX_BIN = "/usr/bin/firefox-esr"
ADMIN_USER = "admin"
ADMIN_PASS = "sunshine"


def wait_for_app(timeout=60):
    start = time.time()
    while time.time() - start < timeout:
        try:
            urllib.request.urlopen(APP_URL, timeout=3)
            print("[bot] app is up")
            return True
        except Exception as e:
            print(f"[bot] waiting for app... ({e})")
            time.sleep(3)
    return False


def main():
    if not wait_for_app():
        return

    options = Options()
    options.add_argument("--headless")
    options.add_argument("--no-sandbox")
    options.add_argument("--disable-dev-shm-usage")
    options.binary_location = FIREFOX_BIN

    service = Service(GECKODRIVER_PATH)

    driver = None
    try:
        driver = webdriver.Firefox(service=service, options=options)
        print("[bot] firefox started")

        driver.get(f"{APP_URL}/index.php")
        time.sleep(2)

        driver.find_element("name", "username").send_keys(ADMIN_USER)
        driver.find_element("name", "password").send_keys(ADMIN_PASS)
        driver.find_element("xpath", "//button[contains(., 'Войти')]").click()
        time.sleep(2)

        print("[bot] logged in")
        driver.get(f"{APP_URL}/comments.php")
        time.sleep(3)
        print("[bot] page title:", driver.title)

    except Exception:
        traceback.print_exc()
    finally:
        if driver:
            driver.quit()


if __name__ == "__main__":
    main()
