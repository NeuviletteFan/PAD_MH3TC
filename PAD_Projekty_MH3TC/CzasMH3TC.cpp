#include <iostream>
#include <Windows.h>
#include <conio.h>
using namespace std;
int zmiana = 1;
int j;


void funkcja() {
SYSTEMTIME czas;
GetSystemTime(&czas);
string kolorki = "0123456789ABCDEF0123456789ABCDEF0";
string wybierz = "color ";
wybierz += kolorki[j];
wybierz += kolorki[j+2];
system(wybierz.c_str());
j++;

char *tydzien[7] {
    "niedziela",
    "poniedzia³ek",
    "wtorek",
    "œroda",
    "czwartek",
    "pi¹tek",
    "sobota"
};

if(zmiana == 1) {
    cout<<"Dziœ jest "<<tydzien[czas.wDayOfWeek];
    zmiana = 2;
} else {
    cout<<"                              "; zmiana = 1;
}
}


int main(int argc, char *argv[]) {
system("chcp 1250");
z:
j = 0;
int ile = 30;

while(ile >= 0) {
    system("cls");
    funkcja();
    Sleep(300);
    ile--;
}

if (ile < 0) {
    cout<<"Czy chcesz kontynuowaæ funkcjê? Jeœli tak, kliknij przycisk 't'";
    char key = getch();

    if (key == 't' || key == 'T') {
        goto z;
    }

}
return 0;
}
