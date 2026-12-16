ad=input("Adınızı Giriniz:")
maas=int(input("Maaşınızı Giriniz:"))
yil=int(input("Çalışma yılınızı giriniz..:"))
if(yil>0 and yil<=5):
    maas=maas+ maas*0.10
elif yil>5 and yil<=10 :
    maas=maas+maas*0.15
elif yil>10:
    maas=maas+maas*0.25
print("Sayın ",ad," zamlı maaşınız ",maas," TL dir")
