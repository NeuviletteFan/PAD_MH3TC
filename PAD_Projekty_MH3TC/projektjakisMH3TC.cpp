
#include <windows.h>
LPSTR Klasa = "Klasa_Okno";
MSG Komunikat;
LRESULT CALLBACK obsluga(HWND hwnd, UINT msg, WPARAM wParam, LPARAM lParam);
HWND dodatek, przycisk;

int WINAPI WinMain(HINSTANCE hInstance, HINSTANCE hPrevInstance, LPSTR lpCmdLine, int nCmdShow) {
    WNDCLASSEX ko;
    ko.cbSize = sizeof(WNDCLASSEX);
    ko.style = 0;
    ko.lpfnWndProc = obsluga;
    ko.cbClsExtra = 0;
    ko.cbWndExtra = 0;
    ko.hInstance = hInstance;
    ko.hIcon = LoadIcon(NULL, IDI_APPLICATION);
    ko.hCursor = LoadCursor(NULL, IDC_ARROW);
    ko.hbrBackground = (HBRUSH) (COLOR_WINDOW + 1);
    ko.lpszMenuName = NULL;
    ko.lpszClassName = Klasa;
    ko.hIconSm = LoadIcon(NULL, IDI_APPLICATION);

    if(!RegisterClassEx(&ko)) {
        MessageBoxW( NULL, L"chyba coœ siê popsu³o..", L"LOL", MB_ICONEXCLAMATION | MB_OK);
        return 1;
    }
    HWND hwnd;
    hwnd = CreateWindowEx(WS_EX_CLIENTEDGE, Klasa, "Tytu³ naszego okienka", WS_OVERLAPPEDWINDOW, CW_USEDEFAULT, CW_USEDEFAULT, 430, 200, NULL, NULL, hInstance, NULL);

    if (hwnd == NULL) {
        MessageBoxW( NULL, L"Okno odmówi³o przyjœcia na œwiat!", L":CCCCCC", MB_ICONEXCLAMATION );
        return 1;
    }


    dodatek = CreateWindowEx( 0, "BUTTON", "Fajny przycisk", WS_CHILD | WS_VISIBLE, 200, 100, 120, 30, hwnd, NULL, hInstance, NULL );
    przycisk = CreateWindowEx( 0, "BUTTON", "XXX", WS_CHILD | WS_VISIBLE | BS_CHECKBOX, 50, 50, 80, 30, hwnd, NULL, hInstance, NULL);

    ShowWindow(hwnd, nCmdShow);
    UpdateWindow(hwnd);

    while(GetMessage(&Komunikat, NULL, 0, 0)) {
        TranslateMessage(&Komunikat);
        DispatchMessage(&Komunikat);
        return Komunikat.wParam;
    }
}


LRESULT CALLBACK obsluga(HWND hwnd, UINT msg, WPARAM wParam, LPARAM lParam) {
        switch(msg) {
        case WM_CLOSE: DestroyWindow(hwnd);
        break;
        case WM_DESTROY: PostQuitMessage(0);
        break;
        case WM_COMMAND: MessageBoxW( hwnd, L"Nacisnął*ś przycisk!", L"lol", MB_ICONINFORMATION );
        break;
        default: return DefWindowProc(hwnd, msg, wParam, lParam);
        }
    return 0;
}

